# Router

`AdaiasMagdiel\Erlenmeyer\Router` stores routes and matches paths. `App` uses it for you.

!!! tip "Explained with examples"
    [Routing](../concepts/routing.md)

## Methods

### `add(string $method, string $route, callable $action, array $middlewares = []): void`

Registers a route. `[name]` matches any characters except `/`. Throws `InvalidArgumentException` for an unknown method.

### `allowedMethods(string $uri): array`

The methods that have a route for the path.

### `redirect(string $from, string $to, bool $permanent = false): void`

Registers a redirect.

### `match(string $method, string $uri): ?array`

Returns `null`, or an array with `type` `redirect` (`to`, `status`) or `route` (`handler`, `middlewares`, `params`). `HEAD` falls back to the `GET` route.
