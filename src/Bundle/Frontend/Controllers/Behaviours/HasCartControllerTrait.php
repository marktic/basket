<?php

declare(strict_types=1);

namespace Marktic\Basket\Bundle\Frontend\Controllers\Behaviours;

use Marktic\Basket\Carts\Actions\FindOrInitCurrentCart;
use Marktic\Basket\Carts\Models\Cart;
use Nip\Http\Request\PsrRequest;

trait HasCartControllerTrait
{
    protected ?Cart $_cart = null;

    protected function getCart(): Cart
    {
        if ($this->_cart === null) {
            $this->_cart = $this->generateCart();
        }
        return $this->_cart;
    }

    protected function generateCart(): Cart
    {
        $request = $this->getRequest();
        if ($request instanceof PsrRequest) {
            $request = $request->getSymfonyRequest();
        }

        return FindOrInitCurrentCart::forRequest($request)->fetch();
    }
}