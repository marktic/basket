# Upgrade notes

## Unreleased

Controllers using `HasCartControllerTrait` now accept both Symfony requests
and the ByTIC `Nip\Http\Request\PsrRequest` wrapper. No controller changes are
required.

For direct calls with the ByTIC wrapper, unwrap its Symfony request:

```php
use Marktic\Basket\Carts\Actions\FindOrInitCurrentCart;

// Before: a Symfony HttpFoundation request
$cart = FindOrInitCurrentCart::forRequest($symfonyRequest)->fetch();

// With bytic/http 2.0.9+: a Nip\Http\Request\PsrRequest
$cart = FindOrInitCurrentCart::forRequest($psrRequest->getSymfonyRequest())->fetch();
```

The original factory, its parameter name and protected Symfony request
property remain unchanged, including for subclasses. The controller uses
the wrapper's own `getSymfonyRequest()`, including its cloned request when
the wrapper was constructed with the default clone behavior. No classes,
methods, interfaces, configuration keys or services are deprecated here.

Cookie/session behavior is unchanged: request cookie mutations do not send a
response cookie. Applications needing a persistent browser cookie must set
one on their response.

See [docs/NEXT_MAJOR.md](docs/NEXT_MAJOR.md) for deferred work.
