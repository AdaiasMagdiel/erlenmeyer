# ErlenClient

`AdaiasMagdiel\Erlenmeyer\Testing\ErlenClient` sends requests to an `App` without a server.

!!! tip "Explained with examples"
    [Testing](../../guides/testing.md)

## Methods

### `__construct(App $app, bool $showOutput = false)`

Output is captured unless `$showOutput` is `true`.

### `get|post|put|patch|delete|head|options(string $uri, array $options = []): Response`

Sends a request.

### `request(string $method, string $uri, array $options = []): Response`

Options: `headers`, `query`, `json`, `form_params`, `files`, `body`, `cookies`.

### `withHeaders(array $headers): self`

Headers for every later request.

### `resetHeaders(): self`

Removes them.

### `showOutput(bool $show = true): self`

Lets route output through.

### `getCookieJar(): array`

The cookies the client holds.

### `clearCookies(): self`

Forgets them.
