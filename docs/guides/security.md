# Security

Erlenmeyer gives you few defaults and does not guess. This page lists what **you** must do.

## What the framework does

- Hides error messages unless `setDebug()` is on.
- Ignores `X-Forwarded-For` unless you name your proxies.
- Rejects header injection through PHP's own `header()` checks.
- Marks cookies created by `withCookie()` as `HttpOnly` by default.

It does **not** escape output, validate input, limit request rates or set
security headers. CSRF protection exists but is off until you add it.

## Cross-site scripting (XSS)

Escape every value when you print it, including values from your own database that a user once
typed:

```php
echo htmlspecialchars($comment, ENT_QUOTES, 'UTF-8');
```

See [Templates](../concepts/templates.md#escape-everything).

## SQL injection

Use prepared statements. Never join input into SQL:

```php
$query = $db->prepare('SELECT * FROM users WHERE email = ?');
$query->execute([$req->getFormDataParam('email')]);
```

Column names and `ORDER BY` cannot be placeholders: pick them from a list you wrote.

## Cross-site request forgery (CSRF)

Needed whenever the browser authenticates by cookie, including sessions. APIs that only accept an
`Authorization` header do not need it.

Turn on the built-in protection and put the field in every form:

```php
use AdaiasMagdiel\Erlenmeyer\Csrf;

$app->addMiddleware(Csrf::middleware(['/webhooks/*', '/api/*']));
```

```html+php
<form method="post" action="/profile">
    <?= \AdaiasMagdiel\Erlenmeyer\Csrf::field() ?>
    <button>Save</button>
</form>
```

JavaScript sends the token in the `X-CSRF-Token` header instead. List as exceptions only paths
that do not rely on cookies, such as webhooks with their own signature. Call `Csrf::regenerate()`
after signing in and out.

Also set `samesite` on the [session cookie](../concepts/sessions.md#cookie-settings), and never
change data on `GET`.

## Passwords and sessions

- Store `password_hash()` results and check them with `password_verify()`.
- Call `Session::regenerate()` after signing in and out.
- Limit attempts on sign-in, in the web server or a middleware.

## Authorization

Signing in is not permission. For every record addressed by an ID, check that this user may see
or change it. The [tutorial](../tutorial/notes.md#check-ownership-not-only-sign-in) shows how.

## Files and paths

A value such as `../../.env` must never reach a file function:

```php
$base = realpath(__DIR__ . '/../storage');
$path = realpath($base . '/' . basename($params->name));

if ($path === false || !str_starts_with($path, $base . DIRECTORY_SEPARATOR)) {
    $res->setStatusCode(404)->withText('Not found');
    return;
}
$res->withFile($path);
```

For uploads, see [File uploads](file-uploads.md).

## Security headers

A global middleware covers every page:

```php
$app->addMiddleware(function ($req, $res, $next, $params) {
    $res->setHeader('X-Content-Type-Options', 'nosniff')
        ->setHeader('X-Frame-Options', 'DENY')
        ->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->setHeader('Content-Security-Policy', "default-src 'self'");
    $next($req, $res, $params);
});
```

Adjust the content policy to the resources your pages load.

## Secrets

Keep passwords and keys in environment variables or a `.env` file outside the public folder, and
out of version control.

## Checklist

- [ ] Output escaped, queries prepared
- [ ] CSRF token on every form
- [ ] Ownership checked on every record
- [ ] Only the public folder served, over HTTPS
- [ ] Session cookie with `httponly`, `secure` and `samesite`
- [ ] `setDebug()` off, `display_errors = Off`
- [ ] `composer audit` run and dependencies updated
