# Response

`AdaiasMagdiel\Erlenmeyer\Response` is the outgoing response. Methods that change it return the same object, so they can be chained.

!!! tip "Explained with examples"
    [Responses](../concepts/responses.md) · [Templates](../concepts/templates.md)

## Body

### `withText(string $text): self`

Plain text.

### `withHtml(string $html): self`

HTML, printed as given.

### `withJson($data, int $options = JSON_PRETTY_PRINT): self`

JSON. Throws `RuntimeException` if it cannot be encoded.

### `withTemplate(string $templatePath, array $data = []): self`

Renders a PHP file with `$data` as variables. Throws `RuntimeException` if it does not exist.

### `withFile(string $filePath): self`

A file as an attachment, read into memory. Throws `RuntimeException` if unreadable.

### `withError(int $statusCode, string $message = '', bool $json = true, ?callable $logger = null): self`

Status plus `{"error": ...}`, or plain text. `$logger` receives the code and message.

### `redirect(string $url, int $statusCode = 302): self`

Sets `Location`. Throws `InvalidArgumentException` outside 300–399. Does not stop your code.

### `setBody(string $body): self`

The raw body, without changing headers.

### `getBody(): ?string`

The body so far.

### `getJson(): ?array`

The body decoded from JSON, or `null`.

## Status, headers and cookies

### `__construct(int $statusCode = 200, array $headers = [])`

A new response. Inside handlers, use the one you receive.

### `setStatusCode(int $code): self`

Throws `InvalidArgumentException` outside 100–599.

### `getStatusCode(): int`

The current status.

### `setHeader(string $name, string $value): self`

Sets or replaces a header.

### `removeHeader(string $name): self`

Removes a header, with the same capitalization.

### `getHeaders(): array`

Headers set so far.

### `setContentType(string $contentType): self`

Sets `Content-Type`.

### `getContentType(): string`

The last value set with `setContentType()`.

### `withCookie(string $name, string $value, int $expire = 0, string $path = '/', string $domain = '', bool $secure = false, bool $httpOnly = true, ?string $sameSite = null): self`

Adds a cookie. `$expire` is a Unix time; 0 lasts for the browser session. `sameSite` is `Lax`, `Strict` or `None`.

### `getCookies(): array`

The `Set-Cookie` values added.

### `setCORS(array $options, ?string $requestOrigin = null): self`

Options: `origin`, `methods`, `headers` (text or list), `credentials` (bool), `max_age` (seconds). With a list of origins, sends back the caller's, taken from `$requestOrigin` or the `Origin` header.

## Sending

### `send(): void`

Sends status, headers and body. Throws `RuntimeException` if already sent, or if PHP already sent headers.

### `isSent(): bool`

Whether `send()` ran.

### `clear(): self`

Removes headers, cookies and body; keeps the status. Throws if already sent.

### `static updateFunctions(array $functions = []): void`

Replaces the `header` function, for tests.
