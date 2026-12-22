# Quickstart

This page shows everything you use day to day. It assumes you have
[installed](installation.md) Erlenmeyer.

## A minimal application

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use AdaiasMagdiel\Erlenmeyer\App;
use AdaiasMagdiel\Erlenmeyer\Request;
use AdaiasMagdiel\Erlenmeyer\Response;

$app = new App();

$app->get('/', function (Request $req, Response $res) {
    $res->withHtml('<h1>Hello</h1>');
});

$app->run();
```

Every handler receives the request, the response and the route parameters. You describe the answer
on `$res`, and `run()` sends it.

!!! note "Do I need `send()`?"
    No. `run()` sends the response after your handler returns. Calling `$res->send()` yourself
    also works, but after it you can no longer change headers, so middleware that runs afterwards
    cannot add any.

!!! warning "Change the `$res` you received"
    The return value of a handler is ignored. A `new Response()` created inside a handler is never
    sent unless you call `send()` on it.

## Routes and parameters

```php
$app->get('/users', $listUsers);
$app->post('/users', $createUser);

$app->get('/users/[id]', function ($req, $res, $params) {
    $res->withText("User {$params->id}");
});
```

A parameter matches anything up to the next `/`, so validate it before using it. More in
[Routing](concepts/routing.md).

## Reading input

```php
$app->get('/search', function ($req, $res) {
    $term = $req->getQueryParam('q', '');        // /search?q=php
    $agent = $req->getHeader('User-Agent');
    $res->withJson(['term' => $term, 'agent' => $agent]);
});

$app->post('/contact', function ($req, $res) {
    $email = $req->getFormDataParam('email');    // an HTML form field
    $res->withText('Received');
});
```

More in [Requests](concepts/requests.md).

## Escaping output

Nothing is escaped for you. Escape every value that came from outside before putting it in HTML:

```php
$app->get('/hello/[name]', function ($req, $res, $params) {
    $name = htmlspecialchars($params->name, ENT_QUOTES, 'UTF-8');
    $res->withHtml("<h1>Hello, {$name}</h1>");
});
```

Without it, a visitor could make your page run their script. See [Security](guides/security.md).

## Kinds of response

```php
$res->withHtml('<p>HTML</p>');
$res->withText('Plain text');
$res->withJson(['ok' => true]);
$res->withTemplate(__DIR__ . '/templates/page.php', ['title' => 'Home']);
$res->withFile(__DIR__ . '/files/report.pdf');
$res->redirect('/login');
$res->setStatusCode(201)->setHeader('X-Version', '1');
```

More in [Responses](concepts/responses.md) and [Templates](concepts/templates.md).

## Sessions

```php
use AdaiasMagdiel\Erlenmeyer\Session;

Session::set('user_id', 42);
$id = Session::get('user_id');

Session::flash('message', 'Saved');      // kept until read once
$message = Session::getFlash('message');
```

The session starts the first time you use this class. More in [Sessions](concepts/sessions.md).

## Middleware

Code that runs around your handlers:

```php
$requireToken = function ($req, $res, $next, $params) {
    if ($req->getHeader('X-Token') !== getenv('API_TOKEN')) {
        $res->setStatusCode(401)->withText('Unauthorized');
        return;                       // the handler never runs
    }
    $next($req, $res, $params);
};

$app->get('/admin', $handler, [$requireToken]);   // one route
$app->addMiddleware($logger);                     // every route
```

More in [Middleware](concepts/middleware.md).

## Errors

An uncaught exception produces a generic 500 page and is written to PHP's error log. While
developing, show the message:

```php
$app->setDebug(getenv('APP_ENV') === 'development');
```

More in [Error handling](concepts/errors.md).

## Next

Build something real in the [Tutorial](tutorial/index.md).
