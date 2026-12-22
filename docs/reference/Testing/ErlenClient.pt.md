# ErlenClient

`AdaiasMagdiel\Erlenmeyer\Testing\ErlenClient` envia requisições a um `App` sem servidor.

!!! tip "Explicado com exemplos"
    [Testes](../../guides/testing.md)

## Métodos

### `__construct(App $app, bool $showOutput = false)`

A saída é capturada, a menos que `$showOutput` seja `true`.

### `get|post|put|patch|delete|head|options(string $uri, array $options = []): Response`

Envia uma requisição.

### `request(string $method, string $uri, array $options = []): Response`

Opções: `headers`, `query`, `json`, `form_params`, `files`, `body`, `cookies`.

### `withHeaders(array $headers): self`

Headers para todas as próximas requisições.

### `resetHeaders(): self`

Remove esses headers.

### `showOutput(bool $show = true): self`

Deixa a saída das rotas aparecer.

### `getCookieJar(): array`

Os cookies que o cliente guarda.

### `clearCookies(): self`

Esquece todos.
