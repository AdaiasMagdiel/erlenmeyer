# Requests

`Request` is what the client sent. It is the first argument of every handler and middleware.

!!! danger "Input is not sanitized"
    Query, form, JSON, header and route values arrive exactly as the client sent them. Escape them
    when you print them, use prepared statements for SQL, and validate them before anything else.

## Method and path

```php
$req->getMethod();   // "GET"
$req->getUri();      // "/search" (no query string, still URL-encoded)
```

## Query string and forms

```php
$page = (int) $req->getQueryParam('page', 1);       // /posts?page=2
$email = $req->getFormDataParam('email', '');       // POST field

$req->getQueryParams();                             // all, as arrays
$req->getFormData();
```

A value can be an **array**: `?tag[]=a&tag[]=b`. A visitor can do that to any field, so check
before using string functions:

```php
$email = $req->getFormDataParam('email', '');
if (!is_string($email)) {
    $email = '';
}
```

Form data is what PHP puts in `$_POST`, so it is filled for `POST` requests only. A form using
`_method` is still a `POST` underneath and works. A real `PUT` from an API client sends its data
in the body: read it with `getJson()` or `getRawBody()`.

## JSON

`getJson()` **throws** if the `Content-Type` is not `application/json` (or a type ending in
`+json`) or the body is invalid. An uncaught exception is a 500, so turn it into a 400:

```php
try {
    $data = $req->getJson();
} catch (RuntimeException $e) {
    $res->withError(400, 'Send a valid JSON body');
    return;
}

if (!is_array($data) || !is_string($data['name'] ?? null)) {
    $res->withError(422, 'The "name" field is required');
    return;
}
```

`getJson(assoc: false)` returns objects. `getJson(ignoreContentType: true)` skips the header
check and returns `null` for invalid JSON, useful for webhooks that send the wrong type.

## Raw body

```php
$payload = $req->getRawBody();   // needed to verify webhook signatures
```

## Headers and cookies

```php
$req->getHeader('Authorization');   // case-insensitive, null if absent
$req->hasHeader('X-Requested-With');
$req->getHeaders();                 // names in lower case

$theme = $_COOKIE['theme'] ?? 'light';   // cookies come from PHP directly
```

## Files

```php
$photo = $req->getFile('photo');        // name, type, tmp_name, error, size
$second = $req->getFile('photos', 1);   // from <input name="photos[]" multiple>
```

Handling an upload safely takes care: follow [File uploads](../guides/file-uploads.md).

## Client information

```php
$req->getIp();
$req->getUserAgent();
$req->isAjax();     // X-Requested-With: XMLHttpRequest, which the client may not send
$req->isSecure();   // HTTPS
```

### Behind a proxy

By default `getIp()` is `REMOTE_ADDR`, whoever opened the connection. The `X-Forwarded-For`
header is ignored, because anyone can send it. Behind a proxy or load balancer, name it:

```php
$app->setTrustedProxies(['10.0.0.1']);
```

Then `getIp()` reads `X-Forwarded-For` from right to left, skipping your proxies, and returns the
first other address. List every proxy in the chain. See
[Deployment](../guides/deployment.md#behind-a-reverse-proxy-trusted-ips-and-https-detection).

## See also

[Responses](responses.md) · [Request reference](../reference/Request.md)
