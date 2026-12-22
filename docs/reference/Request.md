# Request

`AdaiasMagdiel\Erlenmeyer\Request` is the incoming request. Its values are not sanitized.

!!! tip "Explained with examples"
    [Requests](../concepts/requests.md) · [File uploads](../guides/file-uploads.md)

## Creating

### `__construct(?array $server = null, ?array $get = null, ?array $post = null, ?array $files = null, string $inputStream = 'php://input', ?string $rawBody = null)`

Defaults to the PHP superglobals. Pass values to build a request in tests. Query parameters are read from `QUERY_STRING`.

## Line and headers

### `getMethod(): string`

Upper case. A `POST` with `_method` or `X-HTTP-Method-Override` of `PUT`, `PATCH` or `DELETE` reports that method.

### `getUri(): string`

Path without the query string, still URL-encoded.

### `getHeader(string $name): ?string`

Case-insensitive.

### `hasHeader(string $name): bool`

Whether the header is present.

### `getHeaders(): array`

All headers, names in lower case.

## Data

### `getQueryParam(string $key, $default = null)`

One query value. It may be an array.

### `getQueryParams(): array`

All query values. Dots in names are kept.

### `getFormDataParam(string $key, $default = null): mixed`

One field of `$_POST`.

### `getFormData(): array`

All of `$_POST`.

### `getJson(bool $assoc = true, bool $ignoreContentType = false)`

Decoded body. Throws `RuntimeException` for a wrong `Content-Type` or invalid JSON; with `$ignoreContentType`, returns `null` for invalid JSON instead.

### `getJsonError(): ?string`

The decoding error, when the `Content-Type` is JSON.

### `getRawBody(): ?string`

The body as received, or `null` when empty.

### `getFiles(): array`

Same structure as `$_FILES`.

### `getFile(string $key, ?int $index = null): ?array`

One upload, or one of a multiple upload by index. `null` when absent.

## Client

### `getIp(): ?string`

`REMOTE_ADDR`, or behind a trusted proxy the first untrusted address of `X-Forwarded-For`, from the right.

### `getUserAgent(): ?string`

The `User-Agent` header.

### `isAjax(): bool`

Whether `X-Requested-With` is `XMLHttpRequest`.

### `isSecure(): bool`

Whether the visitor used HTTPS, from `X-Forwarded-Proto` behind a trusted proxy, otherwise from PHP.

### `static setTrustedProxies(array $ips): void`

Same as `App::setTrustedProxies()`.
