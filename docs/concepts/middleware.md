# Middleware

A middleware is a function that runs around a handler. Use it for what several routes share:
authentication, logging, headers, CSRF checks.

```php
$timing = function ($req, $res, callable $next, $params) {
    $start = microtime(true);          // before the handler

    $next($req, $res, $params);        // the rest of the chain

    $res->setHeader('X-Time', (string) (microtime(true) - $start));   // after
};
```

The signature is `function (Request $req, Response $res, callable $next, stdClass $params): void`.

The code after `$next()` can still change headers because nothing has been sent yet. If a handler
calls `send()` itself, it no longer can.

## Attaching it

```php
$app->addMiddleware($timing);                              // every route
$app->get('/account', $handler, [$requireLogin]);          // one route
$app->group('/admin', $registerRoutes, [$requireAdmin]);   // a group
```

`addMiddleware()` applies to all routes, including those registered before the call.

## Stopping the request

Do not call `$next()`:

```php
$requireLogin = function ($req, $res, $next, $params) {
    if (!\AdaiasMagdiel\Erlenmeyer\Session::has('user_id')) {
        $res->redirect('/login');
        return;
    }
    $next($req, $res, $params);
};
```

## Order

Global first, then groups from the outermost, then the route, each in the order given. With
`addMiddleware($a)`, `addMiddleware($b)` and a route with `[$c]`:

```text
a before → b before → c before → handler → c after → b after → a after
```

## Passing data to the handler

`$params` is an object that travels down the chain:

```php
$loadUser = function ($req, $res, $next, $params) use ($users) {
    $params->user = $users->findByToken($req->getHeader('Authorization'));
    $next($req, $res, $params);
};
```

Always pass the `$params` you received to `$next()`. A new object would erase the route
parameters.

A route parameter with the same name (`/posts/[user]`) would be overwritten, so pick distinct names.

## Middleware with options

Write a function that returns the middleware:

```php
function requireRole(string $role): Closure
{
    return function ($req, $res, $next, $params) use ($role) {
        if (\AdaiasMagdiel\Erlenmeyer\Session::get('role') !== $role) {
            $res->setStatusCode(403)->withText('Forbidden');
            return;
        }
        $next($req, $res, $params);
    };
}

$app->get('/admin', $handler, [requireRole('admin')]);
```

An object with `__invoke()` works the same way and suits middleware with several dependencies.

## When middleware does not run

| Situation             | Global middleware runs? |
| --------------------- | ----------------------- |
| A route matches       | Yes                     |
| 404 handler           | Yes                     |
| Fallback handler      | No                      |
| `$app->redirect()`    | No                      |

Route and group middleware run only when their route matches.

## See also

[CORS and authentication](../guides/handling-cors-and-auth.md) · [Security](../guides/security.md) ·
[Routing](routing.md)
