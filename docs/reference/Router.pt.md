# Router

`AdaiasMagdiel\Erlenmeyer\Router` guarda as rotas e casa os caminhos. O `App` o usa por você.

!!! tip "Explicado com exemplos"
    [Rotas](../concepts/routing.md)

## Métodos

### `add(string $method, string $route, callable $action, array $middlewares = []): void`

Registra uma rota. `[nome]` casa com qualquer caractere exceto `/`. Lança `InvalidArgumentException` para método desconhecido.

### `allowedMethods(string $uri): array`

Os métodos que têm rota para o caminho.

### `redirect(string $from, string $to, bool $permanent = false): void`

Registra um redirecionamento.

### `match(string $method, string $uri): ?array`

Devolve `null`, ou um array com `type` `redirect` (`to`, `status`) ou `route` (`handler`, `middlewares`, `params`). `HEAD` recorre à rota `GET`.
