# Sessions

A session keeps data about one visitor between requests: who is signed in, a cart, a message to
show after a redirect. `Session` is a thin layer over PHP's native sessions.

```php
use AdaiasMagdiel\Erlenmeyer\Session;

Session::set('user_id', 42);
Session::get('user_id');             // 42
Session::get('theme', 'light');      // default when absent
Session::has('user_id');             // true
Session::remove('user_id');
```

The session starts on the first call to this class, so requests that never use it get no cookie.
Make that first call before any output: a session cannot start after headers are sent.

Keys cannot be numbers, because PHP does not save them.

## Flash messages

A message that survives until it is read once, typically across a redirect:

```php
$app->post('/profile', function ($req, $res) {
    Session::flash('message', 'Profile saved');
    $res->redirect('/profile');
});

$app->get('/profile', function ($req, $res) {
    $message = Session::getFlash('message', '');   // removed now
    $res->withText($message);
});
```

`hasFlash()` checks without removing. An unread message stays until something reads it.

## Signing in and out

```php
Session::regenerate();               // new ID: prevents session fixation
Session::set('user_id', $userId);
```

To sign out, remove the data and regenerate again:

```php
Session::remove('user_id');
Session::regenerate();
```

Or erase the whole session at once, which also gives a new ID. You can still flash a message
afterwards:

```php
Session::destroy();
Session::flash('message', 'You signed out');
```

## Cookie settings

The session cookie is `HttpOnly` and `SameSite=Lax` unless you configured stricter values. Add
`secure` yourself when the site uses HTTPS. Configure it before the session starts, typically at
the top of `index.php`:

```php
session_set_cookie_params([
    'httponly' => true,     // JavaScript cannot read it
    'secure' => true,       // only over HTTPS
    'samesite' => 'Lax',    // not sent with cross-site form posts
]);
```

To opt out of these defaults, for example when another site must send the cookie back to yours,
call `session_start()` with your own options before using `Session`.

## Locking

PHP locks the session while a request uses it, so parallel requests from one visitor wait in
line. Before slow work, release it:

```php
Session::set('last_seen', time());
Session::close();
```

A later `Session` call opens it again.

## When not to use sessions

For APIs used by programs or mobile apps, send a token in the `Authorization` header instead.
See [CORS and authentication](../guides/handling-cors-and-auth.md).

## See also

[Tutorial: accounts](../tutorial/accounts.md) · [Security](../guides/security.md) ·
[Session reference](../reference/Session.md)
