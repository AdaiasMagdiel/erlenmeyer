# App

`AdaiasMagdiel\Erlenmeyer\App` registers routes and runs the application.

!!! tip "Explained with examples"
    [Routing](../concepts/routing.md) · [Middleware](../concepts/middleware.md) · [Error handling](../concepts/errors.md)

## Running

### `__construct()`

Registers the default 404 and 500 handlers. It does not start a session.

### `run(): void`

Handles the current request and sends the response. Turns PHP warnings into exceptions while it runs.

### `handle(Request $req, Response $res): Response`

Handles a given request and returns the response. `ErlenClient` uses it. A handler may already have sent the response.

## Routes

### `get|post|put|patch|delete|options|head(string $route, callable $action, array $middlewares = []): void`

Registers a route for that method.

### `any(string $route, callable $action, array $middlewares = []): void`

Registers the route for all seven methods.

### `match(array $methods, string $route, callable $action, array $middlewares = []): void`

Registers the route for the listed methods.

### `route(string $method, string $route, callable $action, array $middlewares = []): void`

Registers one method given as text. Throws `InvalidArgumentException` for an unknown one.

### `group(string $prefix, callable $callback, array $middlewares = []): void`

Routes registered inside `$callback` receive the prefix and the middleware. The callback takes no arguments.

### `redirect(string $from, string $to, bool $permanent = false): void`

Redirects with 302, or 301 when permanent. Runs no middleware.

## Behavior

### `addMiddleware(callable $middleware): void`

Adds a middleware to every route and to the 404 handler.

### `set404Handler(callable $action): void`

Called with `($req, $res, $params)` when nothing matches.

### `set405Handler(callable $action): void`

Called when the path has routes only for other methods. The `Allow` header is already set.

### `setFallbackHandler(callable $action): void`

Replaces the 404 handler. Global middleware does not run before it.

### `setExceptionHandler(string $throwableClass, callable $handler): void`

Handler `($req, $res, $exception)` for a class or interface. Throws `InvalidArgumentException` if it is not a `Throwable`.

### `setDebug(bool $debug = true): void`

Shows error messages on the default error pages. Development only.

### `setTrustedProxies(array $ips): void`

Proxy addresses allowed to set `X-Forwarded-For`. Exact addresses, no ranges.
