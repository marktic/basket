<?php

declare(strict_types=1);

namespace Marktic\Basket\Tests\Carts\Actions;

use ByTIC\PackageBase\Utility\ModelFinder;
use Marktic\Basket\Bundle\Frontend\Controllers\Behaviours\HasCartControllerTrait;
use Marktic\Basket\Carts\Actions\FindOrInitCurrentCart;
use Marktic\Basket\Carts\Models\Cart;
use Marktic\Basket\Carts\Models\Carts;
use Marktic\Basket\Utility\BasketModels;
use Nip\Http\Request\PsrRequest;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

class FindOrInitCurrentCartTest extends TestCase
{
    public function testCookieTakesPrecedenceOverSession(): void
    {
        foreach ($this->requests() as $request) {
            $foundation = $request instanceof PsrRequest ? $request->getSymfonyRequest() : $request;
            $foundation->cookies->set('_cart', 'cookie-id');
            $foundation->setSession(new Session(new MockArraySessionStorage()));
            $foundation->getSession()->set('_cart', 'session-id');

            $cart = $this->createMock(Cart::class);
            $repository = $this->createMock(Carts::class);
            $repository->expects(self::once())->method('findOneByField')->with('uuid', 'cookie-id')->willReturn($cart);

            self::assertSame($cart, $this->action($request, $repository)->fetch());
        }
    }

    public function testSessionIsUsedWhenCookieDoesNotIdentifyACart(): void
    {
        foreach ($this->requests() as $request) {
            $foundation = $request instanceof PsrRequest ? $request->getSymfonyRequest() : $request;
            $foundation->cookies->set('_cart', 'missing');
            $foundation->setSession(new Session(new MockArraySessionStorage()));
            $foundation->getSession()->set('_cart', 'session-id');

            $cart = $this->createMock(Cart::class);
            $repository = $this->createMock(Carts::class);
            $repository->expects(self::exactly(2))->method('findOneByField')
                ->willReturnCallback(static function ($field, $value) use ($cart) {
                    self::assertSame('uuid', $field);

                    return 'session-id' === $value ? $cart : null;
                });

            self::assertSame($cart, $this->action($request, $repository)->fetch());
        }
    }

    public function testNewCartIsStoredInRequestAndSession(): void
    {
        foreach ($this->requests() as $request) {
            $foundation = $request instanceof PsrRequest ? $request->getSymfonyRequest() : $request;
            $foundation->setSession(new Session(new MockArraySessionStorage()));

            $cart = $this->getMockBuilder(Cart::class)->disableOriginalConstructor()->onlyMethods(['save'])->getMock();
            $cart->expects(self::once())->method('save');
            $repository = $this->createMock(Carts::class);
            $repository->expects(self::once())->method('getNew')->willReturn($cart);

            self::assertSame($cart, $this->action($request, $repository)->fetch());
            self::assertNotEmpty($cart->uuid);
            self::assertSame($cart->uuid, $foundation->cookies->get('_cart'));
            self::assertSame($cart->uuid, $foundation->getSession()->get('_cart'));
        }
    }

    public function testGlobalSessionFallback(): void
    {
        $originalSession = $_SESSION ?? null;
        try {
            foreach ($this->requests() as $request) {
                $_SESSION = ['_cart' => 'session-id'];
                $cart = $this->createMock(Cart::class);
                $repository = $this->createMock(Carts::class);
                $repository->expects(self::once())->method('findOneByField')->with('uuid', 'session-id')->willReturn($cart);
                self::assertSame($cart, $this->action($request, $repository)->fetch());

                $_SESSION = [];
                $newCart = $this->getMockBuilder(Cart::class)->disableOriginalConstructor()->onlyMethods(['save'])->getMock();
                $newCart->expects(self::once())->method('save');
                $newRepository = $this->createMock(Carts::class);
                $newRepository->expects(self::once())->method('getNew')->willReturn($newCart);
                self::assertSame($newCart, $this->action($request, $newRepository)->fetch());
                self::assertSame($newCart->uuid, $_SESSION['_cart']);
            }
        } finally {
            if (null === $originalSession) {
                unset($_SESSION);
            } else {
                $_SESSION = $originalSession;
            }
        }
    }

    public function testControllerAcceptsBothRequestTypes(): void
    {
        $property = new \ReflectionProperty(ModelFinder::class, 'models');
        if (\PHP_VERSION_ID < 80100) {
            $property->setAccessible(true);
        }
        $originalModels = $property->getValue();

        try {
            foreach ($this->requests() as $request) {
                $foundation = $request instanceof PsrRequest ? $request->getSymfonyRequest() : $request;
                $foundation->cookies->set('_cart', 'cookie-id');
                $cart = $this->createMock(Cart::class);
                $repository = $this->createMock(Carts::class);
                $repository->expects(self::once())->method('findOneByField')->with('uuid', 'cookie-id')->willReturn($cart);
                $property->setValue(null, [BasketModels::class . '::carts' => $repository]);

                $controller = new class($request) {
                    use HasCartControllerTrait;

                    private $request;

                    public function __construct($request)
                    {
                        $this->request = $request;
                    }

                    public function getRequest()
                    {
                        return $this->request;
                    }

                    public function cart(): Cart
                    {
                        return $this->getCart();
                    }
                };
                self::assertSame($cart, $controller->cart());
                self::assertSame($cart, $controller->cart());
            }
        } finally {
            $property->setValue(null, $originalModels);
        }
    }

    private function requests(): array
    {
        $requests = [new Request()];
        if (class_exists(PsrRequest::class)) {
            $requests[] = new PsrRequest(new Request());
        }

        return $requests;
    }

    private function action($request, Carts $repository): FindOrInitCurrentCart
    {
        $foundation = $request instanceof PsrRequest ? $request->getSymfonyRequest() : $request;
        $action = FindOrInitCurrentCart::forRequest(request: $foundation);
        $property = new \ReflectionProperty(FindOrInitCurrentCart::class, 'repository');
        if (\PHP_VERSION_ID < 80100) {
            $property->setAccessible(true);
        }
        $property->setValue($action, $repository);

        return $action;
    }
}
