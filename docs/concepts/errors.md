# Error handling

Every uncaught exception thrown by a route or middleware reaches an exception handler, so one
failure does not show a broken page.

## The default

The visitor sees only:

```html
<h1>500 Internal Server Error</h1>
```

The exception goes to PHP's error log. In development you can show the message:

```php
$app->setDebug(getenv('APP_ENV') === 'development');
```

Never enable it in production: messages often contain queries, paths or credentials.

## Your own handlers

```php
$app->setExceptionHandler(Throwable::class, function ($req, $res, Throwable $e) {
    error_log((string) $e);                          // you must log it yourself now
    $res->setStatusCode(500)->withText('Something went wrong');
});
```

A handler receives the request, the response and the exception. Set the status, or it stays
whatever it was.

## Exceptions that mean something

Define your own classes to separate expected problems from bugs:

```php
class NotFound extends DomainException {}

$app->setExceptionHandler(NotFound::class, function ($req, $res, NotFound $e) {
    $res->withError(404, $e->getMessage());     // a message you wrote for the client
});

$app->get('/users/[id]', function ($req, $res, $params) use ($users) {
    $user = $users->find($params->id) ?? throw new NotFound('User not found');
    $res->withJson($user);
});
```

This keeps handlers short. Returning the error directly, with `$res->withError()`, is just as
good when only one route needs it.

## Which handler runs

1. The exception's exact class.
2. Its parent classes, nearest first.
3. An interface it implements, in registration order.
4. `Throwable`.

## PHP warnings and notices

Under `run()`, warnings and notices become `ErrorException`, so an undefined variable stops the
request instead of printing into the page. Errors silenced with `@`, errors excluded by
`error_reporting()` and deprecations are left to PHP.

Fatal errors, such as running out of memory, skip your handlers and show a generic "Fatal Error".

## After output was sent

If an error happens after part of the response reached the client, the status can no longer
change. The error is logged.

## 404 is not an exception

Unknown paths go to the [404 handler](routing.md#unknown-paths).

## See also

[Custom handlers](../advanced/custom-handlers.md) · [Security](../guides/security.md)
