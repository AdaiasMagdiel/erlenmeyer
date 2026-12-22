# Response

`AdaiasMagdiel\Erlenmeyer\Response` é a resposta enviada. Os métodos que a alteram devolvem o mesmo objeto, então podem ser encadeados.

!!! tip "Explicado com exemplos"
    [Respostas](../concepts/responses.md) · [Templates](../concepts/templates.md)

## Corpo

### `withText(string $text): self`

Texto puro.

### `withHtml(string $html): self`

HTML, impresso como informado.

### `withJson($data, int $options = JSON_PRETTY_PRINT): self`

JSON. Lança `RuntimeException` se não for possível codificar.

### `withTemplate(string $templatePath, array $data = []): self`

Renderiza um arquivo PHP com `$data` como variáveis. Lança `RuntimeException` se ele não existir.

### `withFile(string $filePath): self`

Um arquivo como anexo, lido para a memória. Lança `RuntimeException` se não puder ser lido.

### `withError(int $statusCode, string $message = '', bool $json = true, ?callable $logger = null): self`

Status mais `{"error": ...}`, ou texto puro. O `$logger` recebe o código e a mensagem.

### `redirect(string $url, int $statusCode = 302): self`

Define `Location`. Lança `InvalidArgumentException` fora de 300–399. Não interrompe o seu código.

### `setBody(string $body): self`

O corpo bruto, sem mudar headers.

### `getBody(): ?string`

O corpo até agora.

### `getJson(): ?array`

O corpo decodificado de JSON, ou `null`.

## Status, headers e cookies

### `__construct(int $statusCode = 200, array $headers = [])`

Uma resposta nova. Dentro dos handlers, use a que você recebe.

### `setStatusCode(int $code): self`

Lança `InvalidArgumentException` fora de 100–599.

### `getStatusCode(): int`

O status atual.

### `setHeader(string $name, string $value): self`

Define ou substitui um header.

### `removeHeader(string $name): self`

Remove um header, com a mesma capitalização.

### `getHeaders(): array`

Os headers definidos até agora.

### `setContentType(string $contentType): self`

Define o `Content-Type`.

### `getContentType(): string`

O último valor definido com `setContentType()`.

### `withCookie(string $name, string $value, int $expire = 0, string $path = '/', string $domain = '', bool $secure = false, bool $httpOnly = true, ?string $sameSite = null): self`

Adiciona um cookie. `$expire` é um tempo Unix; 0 dura a sessão do navegador. `sameSite` é `Lax`, `Strict` ou `None`.

### `getCookies(): array`

Os valores `Set-Cookie` adicionados.

### `setCORS(array $options, ?string $requestOrigin = null): self`

Opções: `origin`, `methods`, `headers` (texto ou lista), `credentials` (bool), `max_age` (segundos). Com uma lista de origens, devolve a de quem chamou, obtida de `$requestOrigin` ou do header `Origin`.

## Envio

### `send(): void`

Envia status, headers e corpo. Lança `RuntimeException` se já foi enviada, ou se o PHP já enviou headers.

### `isSent(): bool`

Se o `send()` já rodou.

### `clear(): self`

Remove headers, cookies e corpo; mantém o status. Lança exceção se já enviada.

### `static updateFunctions(array $functions = []): void`

Substitui a função `header`, para testes.
