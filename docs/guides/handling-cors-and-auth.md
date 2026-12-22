# CORS and authentication

## CORS

A browser blocks JavaScript on one origin (`https://app.example.com`) from reading answers of
another (`https://api.example.com`) unless the API allows it. You need CORS only in that case. It
is not authentication: programs other than browsers ignore it.

For requests with a JSON body or an `Authorization` header, the browser first sends an `OPTIONS`
request, the *preflight*. A global middleware answers it, because global middleware also runs for
paths without an `OPTIONS` route:

```php
$app->addMiddleware(function ($req, $res, $next, $params) {
    $res->setCORS([
        'origin' => ['https://app.example.com', 'http://localhost:5173'],
        'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
        'headers' => ['Content-Type', 'Authorization'],
        'max_age' => 86400,
    ], $req->getHeader('Origin'));

    if ($req->getMethod() === 'OPTIONS') {
        $res->setStatusCode(204);
        return;
    }

    $next($req, $res, $params);
});
```

`'origin' => '*'` allows any site. It is fine for public data, and browsers refuse it together
with `'credentials' => true`, which you need only if the browser must send cookies. With `'*'`, the credentials header
is not sent and a line is written to the log.

!!! warning
    A [fallback handler](../concepts/routing.md#unknown-paths) skips global middleware, so it
    would leave preflights unanswered.

## Choosing how to authenticate

| Client                              | Use                                        |
| ----------------------------------- | ------------------------------------------ |
| Pages rendered by your application  | [Sessions](../concepts/sessions.md) and CSRF tokens |
| Scripts, mobile apps, other servers | A token in the `Authorization` header      |

## Token authentication

Store only a hash of each token, so a leaked database does not leak access:

```php
$requireToken = function ($req, $res, $next, $params) use ($db) {
    if (!preg_match('/^Bearer (\S+)$/', $req->getHeader('Authorization') ?? '', $match)) {
        $res->setHeader('WWW-Authenticate', 'Bearer')->withError(401, 'Missing token');
        return;
    }

    $query = $db->prepare('SELECT id, name FROM users WHERE token_hash = ?');
    $query->execute([hash('sha256', $match[1])]);
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $res->withError(401, 'Invalid token');
        return;
    }

    $params->user = $user;
    $next($req, $res, $params);
};

$app->get('/me', fn($req, $res, $params) => $res->withJson($params->user), [$requireToken]);
```

Create tokens with `bin2hex(random_bytes(32))` and show each one once. Register the CORS
middleware globally and the authentication per route or group, so preflights, which carry no
token, are not rejected.

**Apache** may drop the `Authorization` header. If it does, add
`CGIPassAuth On` to your configuration.

For JWT, add a maintained library such as `firebase/php-jwt` and check it inside the same kind of
middleware.

## See also

[Middleware](../concepts/middleware.md) · [Security](security.md)
