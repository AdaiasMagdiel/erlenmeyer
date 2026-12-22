# Custom handlers

Recipes on top of [Error handling](../concepts/errors.md).

## HTML for pages, JSON for the API

One handler can answer each client in its own format:

```php
$app->setExceptionHandler(Throwable::class, function ($req, $res, Throwable $e) {
    error_log((string) $e);
    $res->setStatusCode(500);

    if (str_starts_with($req->getUri(), '/api/')) {
        $res->withJson(['error' => 'Internal error']);
        return;
    }

    $res->withTemplate(__DIR__ . '/templates/500.php');
});
```

The 404 handler can use the same test.

## Sending errors to a monitoring service

Report first, then answer. A failure while reporting must not replace the answer:

```php
$app->setExceptionHandler(Throwable::class, function ($req, $res, Throwable $e) use ($monitor) {
    try {
        $monitor->capture($e, ['path' => $req->getUri()]);
    } catch (Throwable $failure) {
        error_log((string) $failure);
    }

    error_log((string) $e);
    $res->setStatusCode(500)->withText('Something went wrong');
});
```

Do not log passwords, tokens or whole request bodies.

## One interface for expected errors

```php
interface HttpError extends Throwable
{
    public function status(): int;
}

final class Conflict extends RuntimeException implements HttpError
{
    public function status(): int
    {
        return 409;
    }
}

$app->setExceptionHandler(HttpError::class, function ($req, $res, HttpError $e) {
    $res->withError($e->status(), $e->getMessage());   // a message written for the client
});
```

## See also

[Error handling](../concepts/errors.md) · [ExceptionHandler reference](../reference/ExceptionHandler.md)
