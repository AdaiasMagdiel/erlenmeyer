# Routing

A route connects an HTTP method and a path to a function.

```php
$app->get('/about', function ($req, $res, $params) {
    $res->withText('About us');
});
```

The handler can be any callable: a closure, a function name, `[$object, 'method']` or an
invokable object. See [Organizing a project](../guides/project-layout.md) for controllers.

## Methods

```php
$app->get('/users', $list);
$app->post('/users', $create);
$app->put('/users/[id]', $replace);
$app->patch('/users/[id]', $update);
$app->delete('/users/[id]', $remove);
$app->options('/users', $preflight);
$app->head('/users', $headers);

$app->match(['GET', 'POST'], '/contact', $contact);   // several
$app->any('/webhook', $webhook);                      // all of them
```

`GET` also answers `HEAD`, unless you register a `HEAD` route for the same path.

A path that exists only for other methods answers **405** with an `Allow` header. Change the page
with `set405Handler()`. Global middleware runs before it.

## Parameters

Names in square brackets capture part of the path:

```php
$app->get('/posts/[year]/[slug]', function ($req, $res, $params) {
    $res->withJson(['year' => $params->year, 'slug' => $params->slug]);
});

$app->get('/reports/report-[year].pdf', $download);   // inside a segment
```

A parameter matches any characters except `/` and arrives URL-decoded. Everything outside the
brackets is literal text. An encoded slash (`%2F`) stays encoded.

### Validating parameters

There are no type rules such as `[id:int]`. Check the value in the handler:

```php
$app->get('/users/[id]', function ($req, $res, $params) {
    if (!ctype_digit($params->id)) {
        $res->setStatusCode(404)->withText('Not found');
        return;
    }
    $res->withJson(['id' => (int) $params->id]);
});
```

A parameter is user input. It may contain spaces, `<` or `..`: never put it in a file path or in
HTML without checking it. See [Security](../guides/security.md).

## Route groups

Share a prefix and middleware:

```php
$app->group('/admin', function () use ($app) {
    $app->get('/users', $listUsers);              // GET /admin/users

    $app->group('/reports', function () use ($app) {
        $app->get('/sales', $sales);              // GET /admin/reports/sales
    }, [$requireAccountant]);
}, [$requireAdmin]);
```

Groups nest. `/admin/reports/sales` runs `$requireAdmin`, then `$requireAccountant`, then the
handler. An empty prefix (`''`) shares only the middleware.

## Redirects

```php
$app->redirect('/old-blog', '/blog');          // 302, temporary
$app->redirect('/legacy', '/', true);          // 301, permanent
```

Use 301 only when the change is final: browsers remember it. Redirects are checked before routes
and do **not** run middleware. To redirect with a rule, such as requiring sign-in, call
`$res->redirect()` from a handler.

## Unknown paths

```php
$app->set404Handler(function ($req, $res) {
    $res->setStatusCode(404)->withTemplate(__DIR__ . '/templates/404.php');
});
```

A *fallback handler* replaces the 404 handler and decides for itself, which suits a single-page
application:

```php
$app->setFallbackHandler(function ($req, $res) {
    $res->withHtml(file_get_contents(__DIR__ . '/public/app.html'));
});
```

!!! warning
    Global middleware runs before the 404 handler, but **not** before a fallback handler.

## Order and precedence

1. Redirects.
2. Routes without parameters. `/users/new` wins over `/users/[id]`, whatever the order.
3. Routes with parameters whose first segment is the same, in registration order.
4. Routes whose first segment is a parameter.

Registering the same method and path again replaces the earlier handler.

## See also

[Middleware](middleware.md) · [Requests](requests.md) · [Router reference](../reference/Router.md)
