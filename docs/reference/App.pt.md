# App

`AdaiasMagdiel\Erlenmeyer\App` registra as rotas e executa a aplicação.

!!! tip "Explicado com exemplos"
    [Rotas](../concepts/routing.md) · [Middleware](../concepts/middleware.md) · [Tratamento de erros](../concepts/errors.md)

## Execução

### `__construct()`

Registra os handlers padrão de 404 e 500. Não inicia sessão.

### `run(): void`

Trata a requisição atual e envia a resposta. Durante a execução, transforma warnings do PHP em exceções.

### `handle(Request $req, Response $res): Response`

Trata uma requisição informada e devolve a resposta. O `ErlenClient` usa este método. Um handler pode já ter enviado a resposta.

## Rotas

### `get|post|put|patch|delete|options|head(string $route, callable $action, array $middlewares = []): void`

Registra uma rota para o método.

### `any(string $route, callable $action, array $middlewares = []): void`

Registra a rota para os sete métodos.

### `match(array $methods, string $route, callable $action, array $middlewares = []): void`

Registra a rota para os métodos informados.

### `route(string $method, string $route, callable $action, array $middlewares = []): void`

Registra um método informado como texto. Lança `InvalidArgumentException` se for desconhecido.

### `group(string $prefix, callable $callback, array $middlewares = []): void`

As rotas registradas dentro de `$callback` recebem o prefixo e os middlewares. O callback não recebe argumentos.

### `redirect(string $from, string $to, bool $permanent = false): void`

Redireciona com 302, ou 301 se permanente. Não executa middleware.

## Comportamento

### `addMiddleware(callable $middleware): void`

Adiciona um middleware a todas as rotas e ao handler de 404.

### `set404Handler(callable $action): void`

Chamado com `($req, $res, $params)` quando nada casa.

### `set405Handler(callable $action): void`

Chamado quando o caminho só tem rotas para outros métodos. O header `Allow` já está definido.

### `setFallbackHandler(callable $action): void`

Substitui o handler de 404. O middleware global não roda antes dele.

### `setExceptionHandler(string $throwableClass, callable $handler): void`

Handler `($req, $res, $excecao)` para uma classe ou interface. Lança `InvalidArgumentException` se não for um `Throwable`.

### `setDebug(bool $debug = true): void`

Mostra as mensagens nas páginas de erro padrão. Só em desenvolvimento.

### `setTrustedProxies(array $ips): void`

Endereços de proxy autorizados a definir `X-Forwarded-For`. Endereços exatos, sem faixas.
