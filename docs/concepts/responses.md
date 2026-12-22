# Responses

`Response` collects the status, headers, cookies and body. Nothing reaches the client until it is
sent, which `run()` does after your handler returns.

## Body

```php
$res->withText('Plain text');
$res->withHtml('<h1>HTML</h1>');
$res->withJson(['id' => 1]);                                    // pretty-printed
$res->withJson(['id' => 1], JSON_UNESCAPED_UNICODE);            // your own flags
$res->withTemplate(__DIR__ . '/templates/home.php', ['n' => 1]);
```

Each sets the matching `Content-Type`. For pages, see [Templates](templates.md). `withHtml()`
prints exactly what you give it, so escape user data.

Each call **replaces** the body. To build it in parts, join the string yourself first.

## Status and headers

```php
$res->setStatusCode(201)
    ->setHeader('Location', '/users/7')
    ->withJson(['id' => 7]);

$res->removeHeader('X-Debug');
```

Header names are kept as you write them, so use the same capitalization when replacing one.

## Redirects

```php
$res->redirect('/login');        // 302
$res->redirect('/new-url', 301); // permanent
```

`redirect()` does not stop your code: `return` after it.

After a successful form `POST`, redirect. Otherwise reloading the page submits it again.

!!! warning "Open redirects"
    Do not redirect to a URL taken from the request, such as `?next=`, without checking it. Accept
    only local paths:

    ```php
    $next = $req->getQueryParam('next', '/');
    if (!is_string($next) || !preg_match('#^/(?![/\\\\])#', $next)) {
        $next = '/';
    }
    $res->redirect($next);
    ```

## Errors

```php
$res->withError(404, 'User not found');        // {"error": "User not found"}
$res->withError(403, 'Forbidden', false);      // plain text
```

## Cookies

```php
$res->withCookie('theme', 'dark', time() + 86400 * 30, secure: true, httpOnly: false);
$res->withCookie('theme', '', 1);              // delete: a date in the past
```

The arguments are `name, value, expire, path, domain, secure, httpOnly, sameSite`. Read cookies
from `$_COOKIE`.

`sameSite` controls whether the cookie travels with requests started by other sites:

```php
$res->withCookie('prefs', 'compact', secure: true, sameSite: 'Lax');
```

`'Strict'` never sends it, `'Lax'` sends it when the visitor follows a link, and `'None'` always
sends it and requires `secure`. For the session cookie, see
[Sessions](sessions.md#cookie-settings).

## Files

```php
$res->withFile(__DIR__ . '/../storage/invoice.pdf');   // downloads as an attachment
$res->removeHeader('Content-Disposition');             // or show it in the browser
```

The whole file is read into memory; let the web server deliver large or public files. Never build
the path from user input without checking it, or visitors can download any file: see
[Security](../guides/security.md#files-and-paths).

## CORS

```php
$res->setCORS([
    'origin' => ['https://app.example.com'],
    'methods' => ['GET', 'POST'],
    'headers' => ['Content-Type', 'Authorization'],
], $req->getHeader('Origin'));
```

A full setup with preflight requests is in
[CORS and authentication](../guides/handling-cors-and-auth.md).

## Sending early and streaming

```php
$res->withText('ok')->send();
```

`send()` works once; calling it again throws. For output too large to hold in memory, `echo` and
`flush()` yourself, setting headers with `header()` **before** the first byte. Start any session
before that too.

## See also

[Requests](requests.md) · [Response reference](../reference/Response.md)
