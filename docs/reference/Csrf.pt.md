# Csrf

`AdaiasMagdiel\Erlenmeyer\Csrf` protege formulários contra cross-site request forgery. Veja [Segurança](../guides/security.md#cross-site-request-forgery-csrf).

### `static middleware(array $except = [], ?callable $onFailure = null): Closure`

Recusa com 403 `POST`, `PUT`, `PATCH` e `DELETE` sem o token. `$except` lista caminhos, e um `*` no final casa um prefixo. `$onFailure` recebe `($req, $res)`.

### `static field(): string`

O campo oculto `_csrf` para um formulário.

### `static token(): string`

O token da sessão, aceito também no header `X-CSRF-Token`.

### `static regenerate(): void`

Troca o token.
