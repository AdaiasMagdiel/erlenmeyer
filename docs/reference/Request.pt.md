# Request

`AdaiasMagdiel\Erlenmeyer\Request` é a requisição recebida. Os valores não são sanitizados.

!!! tip "Explicado com exemplos"
    [Requisições](../concepts/requests.md) · [Upload de arquivos](../guides/file-uploads.md)

## Criação

### `__construct(?array $server = null, ?array $get = null, ?array $post = null, ?array $files = null, string $inputStream = 'php://input', ?string $rawBody = null)`

Por padrão usa as superglobais do PHP. Informe valores para montar uma requisição em testes. Os parâmetros de query são lidos de `QUERY_STRING`.

## Linha e headers

### `getMethod(): string`

Em maiúsculas. Um `POST` com `_method` ou `X-HTTP-Method-Override` igual a `PUT`, `PATCH` ou `DELETE` informa esse método.

### `getUri(): string`

Caminho sem a query string, ainda codificado.

### `getHeader(string $name): ?string`

Ignora maiúsculas e minúsculas.

### `hasHeader(string $name): bool`

Se o header está presente.

### `getHeaders(): array`

Todos os headers, com nomes em minúsculas.

## Dados

### `getQueryParam(string $key, $default = null)`

Um valor da query. Pode ser um array.

### `getQueryParams(): array`

Todos os valores da query. Pontos nos nomes são mantidos.

### `getFormDataParam(string $key, $default = null): mixed`

Um campo de `$_POST`.

### `getFormData(): array`

Todo o `$_POST`.

### `getJson(bool $assoc = true, bool $ignoreContentType = false)`

Corpo decodificado. Lança `RuntimeException` para `Content-Type` errado ou JSON inválido; com `$ignoreContentType`, devolve `null` para JSON inválido.

### `getJsonError(): ?string`

O erro de decodificação, quando o `Content-Type` é JSON.

### `getRawBody(): ?string`

O corpo como chegou, ou `null` se vazio.

### `getFiles(): array`

Mesma estrutura de `$_FILES`.

### `getFile(string $key, ?int $index = null): ?array`

Um upload, ou um item de upload múltiplo pelo índice. `null` se não existir.

## Cliente

### `getIp(): ?string`

`REMOTE_ADDR` ou, atrás de um proxy confiável, o primeiro endereço não confiável do `X-Forwarded-For`, da direita para a esquerda.

### `getUserAgent(): ?string`

O header `User-Agent`.

### `isAjax(): bool`

Se `X-Requested-With` é `XMLHttpRequest`.

### `isSecure(): bool`

Se o visitante usou HTTPS: pelo `X-Forwarded-Proto` atrás de um proxy confiável, senão pelo PHP.

### `static setTrustedProxies(array $ips): void`

O mesmo que `App::setTrustedProxies()`.
