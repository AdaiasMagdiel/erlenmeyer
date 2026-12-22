# Csrf

`AdaiasMagdiel\Erlenmeyer\Csrf` protects forms from cross-site request forgery. See [Security](../guides/security.md#cross-site-request-forgery-csrf).

### `static middleware(array $except = [], ?callable $onFailure = null): Closure`

Refuses `POST`, `PUT`, `PATCH` and `DELETE` without the token, with a 403. `$except` lists paths, a trailing `*` matching a prefix. `$onFailure` receives `($req, $res)`.

### `static field(): string`

The hidden `_csrf` input for a form.

### `static token(): string`

The session token, also accepted in the `X-CSRF-Token` header.

### `static regenerate(): void`

Replaces the token.
