# Next major and compatibility cleanup

No package release version is inferred here. Items are candidates, not
announced deprecations. Evaluate consumers and dependency support before
making breaking changes.

## Remove in the next major release

| Component | Location | Replacement | Reason | Removal condition |
|-----------|----------|-------------|--------|-------------------|
| Empty legacy classmap | `composer.json`, `legacy/` | PSR-4 autoloading | No legacy classes are currently isolated | Remove only when there is no compatibility code left and the release can make the change safely. |

## Remove when dropping older Symfony versions

| Component | Location | Replacement | Reason | Removal condition |
|-----------|----------|-------------|--------|-------------------|
| Symfony request factory/property | `src/Carts/Actions/FindOrInitCurrentCart.php` | None selected | Existing public factory and protected property are extension points | Only reconsider in a breaking release after evaluating consumers and supported request types. |

The current ByTIC wrapper delegates to a Symfony request; dropping an older
Symfony version alone does not make the wrapper unnecessary.

## Remove when increasing the minimum PHP version

| Component | Location | Replacement | Reason | Removal condition |
|-----------|----------|-------------|--------|-------------------|
| PHP 8.0 syntax constraint | Production PHP | Newer language features where useful | Keep existing declared PHP support | Revisit only after an announced PHP minimum increase and dependency tests. |

## Remove when upgrading other dependencies

| Component | Location | Replacement | Reason | Removal condition |
|-----------|----------|-------------|--------|-------------------|
| Older locale detector resolution | `bytic/translation` dependency tree | `bytic/locale-detector` 1.0.12+ | 1.0.10 limits HttpFoundation to Symfony 5/6; 1.0.12 requires PHP 8.2 and `intl` | Applications upgrade their dependency set and meet its platform requirements. |
| Abandoned gateway dependency | `paytic/payments-gateways` dependency tree | Maintained upstream alternative | `paylike/php-api` is abandoned | Upstream gateway dependency is replaced or no longer needed. |

## Future API improvements

| Component | Location | Replacement | Reason | Removal condition |
|-----------|----------|-------------|--------|-------------------|
| Cart request handling | `FindOrInitCurrentCart` | Explicit request/session and response-cookie integration | Current behavior mutates request cookies, not response headers; changing it now would alter behavior | Design and document a migration in a major release. |
| Public and protected types | `src/` | Reviewed native types, final or readonly declarations where appropriate | Existing consumers may extend classes, override methods or mutate properties | Only after a public API and backward-compatibility review. |
| Quality debt | `src/`, views, test configuration | Current dependency APIs and focused analysis configuration | Existing static-analysis errors, formatting differences and PHPUnit/PHP deprecations remain | Fix individually without changing public behavior; no blanket exclusions. |

The CI matrix covers the HTTP component versions only. Full Symfony
component alignment, PHP 8.0–8.4, lowest dependencies and a release-to-release
automated backward-compatibility comparison remain unverified. Do not remove
the classmap solely because a new major is released.
