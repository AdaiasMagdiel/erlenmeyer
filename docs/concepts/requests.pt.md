# Handling Requests

!!! note "Tradução em andamento"
    Esta página ainda não foi traduzida para pt-BR e está exibindo o conteúdo original em inglês. [Ajude a traduzir](https://github.com/AdaiasMagdiel/Erlenmeyer).


Erlenmeyer’s `Request` object gives you a clean, expressive way  
to interact with incoming HTTP requests — from query strings and forms  
to JSON payloads, uploaded files, and headers.

---

## Accessing the Request

Every route in Erlenmeyer receives the request object as the first argument:

```php
$app->get('/hello', function (Request $req, Response $res) {
    $name = $req->getQueryParam('name', 'world');
    $res->withText("Hello, {$name}!")->send();
});
```

Here, `/hello?name=Adaias` responds with:

```
Hello, Adaias!
```

And `/hello` responds with:

```
Hello, world!
```

---

## Reading Query and Form Data

```php
$name = $req->getQueryParam('name');   // ?name=John
$email = $req->getFormDataParam('email'); // POST form input
```

You can also get all parameters at once:

```php
$req->getQueryParams(); // returns array
$req->getFormData();    // returns array
```

---

## Working with JSON

Erlenmeyer automatically decodes JSON payloads when the `Content-Type`
header is `application/json`.

```php
$app->post('/api/data', function (Request $req, Response $res) {
    $data = $req->getJson();
    $res->withJson(['received' => $data])->send();
});
```

If the request body isn’t valid JSON, you can safely handle it:

```php
if ($req->getJsonError()) {
    $res->withError(400, "Invalid JSON: " . $req->getJsonError())->send();
    return;
}
```

---

## Headers and Metadata

```php
$agent = $req->getHeader('User-Agent');
$all   = $req->getHeaders();

if ($req->isSecure()) {
    // Request made over HTTPS
}

if ($req->isAjax()) {
    // X-Requested-With: XMLHttpRequest
}
```

---

## Accessing Files

Uploaded files are available through `getFile()` or `getFiles()`:

```php
$file = $req->getFile('avatar');

if (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2_000_000) {
    return $res->withError(400, 'Invalid upload');
}

// Decide the type from the content. The name and type sent by the client can be anything.
$extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
$type = mime_content_type($file['tmp_name']);

if (!isset($extensions[$type])) {
    return $res->withError(415, 'Only JPEG and PNG images are accepted');
}

// Generate the name yourself, and store it outside the public directory.
$name = bin2hex(random_bytes(16)) . '.' . $extensions[$type];
move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $name);
```

For multiple uploads under the same key:

```php
$file1 = $req->getFile('images', 0);
$file2 = $req->getFile('images', 1);
```

---

## Getting Client Info

```php
$ip = $req->getIp();
$ua = $req->getUserAgent();
```

By default, `getIp()` returns `REMOTE_ADDR` — the address of whoever opened the TCP
connection. It does **not** trust the `X-Forwarded-For` header, because any client can send
that header with an arbitrary value; trusting it blindly lets a client spoof its IP for
rate limiting, audit logs, or IP-based access rules.

If your app sits behind a reverse proxy or load balancer, tell Erlenmeyer which peer is
allowed to set that header:

```php
$app->setTrustedProxies(['10.0.0.1']); // your proxy's IP
```

Once `REMOTE_ADDR` matches an entry in that list, `getIp()` reads `X-Forwarded-For` from right to
left, skipping your trusted proxies, and returns the first other address. Anything further left may
have been written by the client. If requests pass through more than one proxy, list all of them.
With no trusted proxies configured (the default), `X-Forwarded-For` is ignored entirely.

See [Guides → Deploying to Production](../guides/deployment.md#behind-a-reverse-proxy-trusted-ips-and-https-detection)
for the Nginx/Traefik/Caddy setups where this actually comes up.

---

## Handling Tokens or Auth Checks

Because the `Request` gives you direct access to headers and params,
you can implement lightweight auth guards easily:

```php
if ($req->getQueryParam('token') !== 'secret') {
    $res->withText('Unauthorized')->setStatusCode(401)->send();
    return;
}
```

!!! tip "Combine with middleware"
	For real-world applications, prefer wrapping authentication or validation logic in a middleware — it’s cleaner and reusable across multiple routes.

---

## Low-level Access

When needed, you can also inspect the raw body or decoded JSON directly:

```php
$raw = $req->getRawBody();
$json = $req->getJson(true); // associative array
```

---

## Summary

| Method                             | Description              |
| ---------------------------------- | ------------------------ |
| `getQueryParam($key, $default)`    | Read query string values |
| `getFormDataParam($key, $default)` | Read POST form fields    |
| `getJson()`                        | Decode JSON payloads     |
| `getHeader($name)`                 | Retrieve a header        |
| `getFile($key)`                    | Get uploaded file info   |
| `getIp()` / `getUserAgent()`       | Access client metadata   |
| `isAjax()` / `isSecure()`          | Detect request type      |

---

!!! danger "Input is not sanitized"
    Query, form, JSON, header and route values arrive exactly as the client sent them.
    Escape them when you print them (`htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`),
    use prepared statements for SQL, and validate them before using them anywhere else.
