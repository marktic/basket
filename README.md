# Marktic Basket

A reusable ByTIC/Nip library for shopping carts, cart items, orders and checkout.
It is not a Symfony bundle. The host application supplies the database,
configured models and service-provider integration.

## Requirements and installation

The package declares PHP 8.0 or newer; actual dependency versions impose their
own PHP and extension requirements. The cart HTTP integration has been tested
on PHP 8.5 with Symfony HttpFoundation and HttpKernel 6.4, 7.4 and 8.1 (other
Symfony components in those installations were not necessarily the same
version). Other PHP and Symfony combinations have not been verified.

```sh
composer require marktic/basket
```

ByTIC's `PsrRequest` integration requires `bytic/http` 2.0.9 or later; current
2.0.9+ releases require PHP 8.2 or newer. It is optional for applications
using Symfony requests directly. Composer resolves compatible dependency
versions and required PHP extensions.

## Configuration and usage

The existing PHP configuration is `config/mkt_basket.php`, under the
`mkt_basket` configuration key. It defines model classes, table names and
the database connection and migration settings; use the host application's
configuration mechanism to override them. The service provider is
`Marktic\Basket\BasketServiceProvider`.

Given a configured host application and a Symfony request:

```php
use Marktic\Basket\Carts\Actions\FindOrInitCurrentCart;

$cart = FindOrInitCurrentCart::forRequest($request)->fetch();
```

For `Nip\Http\Request\PsrRequest`, pass `$request->getSymfonyRequest()` to
`forRequest()`. Controllers using `HasCartControllerTrait` unwrap the request
automatically. The cart
lookup checks the request cookie first, then the attached Symfony session (or
`$_SESSION` when no session is attached). On creation, the request cookie bag
and session are updated; updating the request cookie bag does **not** send a
`Set-Cookie` response header.

## Development

Install development dependencies with `composer install`. They require their
own PHP extensions, including `mysqli`; newer locale-detector versions also
require `intl`. Available commands are `composer test`, `composer analyse`,
`composer cs:check` and `composer cs:fix`. The repository-wide analysis and
coding-standard checks currently report pre-existing issues; see
[the next-major checklist](docs/NEXT_MAJOR.md). Composer's lock file is not
tracked for this library.

Public APIs and configuration are retained where possible. No APIs are newly
deprecated in this change. See [UPGRADE.md](UPGRADE.md) for request migration
and [legacy/README.md](legacy/README.md) for compatibility-code policy.

## Inspiration

- https://github.com/darryldecode/laravelshoppingcart
- https://github.com/lukepolo/laracart
- https://github.com/vanilophp/cart
- https://github.com/faustbrian/laravel-basket
- https://github.com/Lenius/basket
- https://github.com/spryker/shared-cart
- https://github.com/spryker/persistent-cart
- https://github.com/blesta/pricing
- https://github.com/Sylius/SyliusCartBundle
- https://github.com/Sylius/Cart
- https://github.com/Sylius/Order
