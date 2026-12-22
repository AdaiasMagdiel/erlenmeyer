# Handling Responses

!!! note "Tradução em andamento"
    Esta página ainda não foi traduzida para pt-BR e está exibindo o conteúdo original em inglês. [Ajude a traduzir](https://github.com/AdaiasMagdiel/Erlenmeyer).


The `Response` object in Erlenmeyer gives you full control over what is sent back to the client —  
whether it’s plain text, HTML, JSON, or file downloads.

It’s designed to be **explicit and fluent**: each method changes and returns the same `Response` instance,  
allowing for fluent chaining and predictable output.

---

## Sending Basic Responses

The simplest way to send a response:

```php
$app->get('/hello', function ($req, $res) {
    $res->withText('Hello, world!')->send();
});
```

This sets a `Content-Type: text/plain; charset=UTF-8` header
and flushes the text directly to the client.

---

## Sending HTML

```php
$app->get('/', function ($req, $res) {
    $html = "<h1>Welcome to Erlenmeyer ⚗️</h1>";
    $res->withHtml($html)->send();
});
```

By default, the framework adds:

```
Content-Type: text/html; charset=UTF-8
```

---

## Sending JSON

```php
$app->get('/api/info', function ($req, $res) {
    $data = ['status' => 'ok', 'framework' => 'Erlenmeyer'];
    $res->withJson($data)->send();
});
```

Internally, `withJson()`:

- Encodes arrays and objects via `json_encode()`,
- Sets the `Content-Type: application/json` header,
- And automatically applies UTF-8 encoding.

---

## Setting Status Codes

You can easily set status codes before sending:

```php
$res->withText('Unauthorized')->setStatusCode(401)->send();
```

or chain fluently:

```php
$res->setStatusCode(201)->withJson(['created' => true])->send();
```

---

## Redirects

Redirects are just another response type:

```php
$res->redirect('/new-location');
```

You can specify whether it’s permanent:

```php
$res->redirect('/new-home', 301);
```

---

## Custom Headers

Add or replace headers using `setHeader()`:

```php
$res->setHeader('X-Powered-By', 'Erlenmeyer')
    ->withText('OK')
    ->send();
```

Or multiple at once:

```php
$res->setHeader('Cache-Control', 'no-store')
    ->setHeader('X-Frame-Options', 'DENY')
    ->withText('Secure')
    ->send();
```

---

## Sending Files

For binary or downloadable responses:

```php
$app->get('/download', function ($req, $res) {
    $res->withFile('assets/banner.jpg')->send();
});
```

This automatically sets the MIME type and sends the file as a download. The whole file is loaded into memory, so
let the web server deliver very large files.

---

## JSON Error Helpers

For quick API responses:

```php
$res->withError(404, 'Not found')->send();
```

This produces a JSON body like:

```json
{
  "error": "Not found"
}
```

and sets both `Content-Type: application/json` and HTTP 404.

---

## Working with Cookies

You can add cookies easily:

```php
$res->withCookie('session', 'abc123', secure: true, httpOnly: true);
```

And clear them:

```php
// A date in the past removes the cookie
$res->withCookie('session', '', expire: 1);
```

---

## Combining Responses and Middleware

Because the response is mutable, it can be safely modified in middlewares:

```php
$headers = function ($req, $res, $next, $params) {
    $res->setHeader('X-Request-ID', uniqid());
    $next($req, $res, $params);
};
```

!!! tip "Functional design"
	Middlewares and handlers share the same `Response` instance,
	so all mutations (headers, status codes, cookies) persist across the chain.

---

## Full Example

```php
$app->get('/profile', function ($req, $res) {
    $user = ['id' => 1, 'name' => 'Ada Lovelace'];

    $res->setHeader('X-Powered-By', 'Erlenmeyer')
        ->setStatusCode(200)
        ->withJson($user)
        ->send();
});
```

Response headers:

```
HTTP/1.1 200 OK
Content-Type: application/json; charset=UTF-8
X-Powered-By: Erlenmeyer
```

Body:

```json
{ "id": 1, "name": "Ada Lovelace" }
```

---

## Summary

| Method                          | Description           |
| ------------------------------- | --------------------- |
| `withText($text)`               | Sends plain text      |
| `withHtml($html)`               | Sends HTML content    |
| `withJson($data)`               | Sends JSON payload    |
| `withFile($path)`               | Streams a file        |
| `setHeader($key, $value)`       | Sets a single header  |
| `setStatusCode($code)`          | Sets HTTP status      |
| `redirect($url, $code = 302)`   | Redirects the request |
| `withError($code, $message)`    | Sends a JSON error    |
| `withCookie($name, $value)`     | Adds a cookie         |

---

!!! note "Under the hood"
	Erlenmeyer buffers all response data until you call `send()`.
	This gives you freedom to build, modify, and compose responses
	before anything is sent to the client — full control, zero magic.
