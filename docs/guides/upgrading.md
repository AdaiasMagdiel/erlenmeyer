# Upgrading

## From 7.0 to 7.1

Nothing needs rewriting, but check these:

- A path that exists for another method now answers 405 instead of 404.
- The session cookie is `HttpOnly` and `SameSite=Lax` by default. If another site must post back to
  yours with the session, such as a payment or single sign-on return, start the session yourself
  with `'cookie_samesite' => 'None'` and `'cookie_secure' => true`.
- `ErlenClient` keeps cookies and turns warnings into errors, so a test may now fail where the
  real application would too.
- `setCORS()` no longer sends credentials with a `'*'` origin.

## From 6.x to 7.0

Update the constraint in `composer.json`:

```bash
composer require adaiasmagdiel/erlenmeyer:^7.0
```

Then check each change.

| Change | What to do |
| ------ | ---------- |
| `App` no longer starts the session | Use the `Session` class, or call `session_start()` before reading `$_SESSION`. |
| Error pages hide the message | Read the log, or `setDebug()` in development. |
| Route parameters accept anything but `/`, decoded | Validate in the handler and escape output. |
| Text outside `[param]` is literal | Replace regular expressions written in routes. |
| `getUri()` is no longer filtered | Escape it when printing. |
| `GET` routes answer `HEAD` | Usually nothing. |
| `getIp()` behind proxies | List **every** proxy in `setTrustedProxies()`. |
| `setCORS()` with several origins returns one | Pass `$req->getHeader('Origin')` in tests. |
| Cookie values use `rawurlencode()` | Nothing, unless another program reads them. |
| `Session::set()` rejects numeric keys | Use a text key, such as `"user_42"`. |

## From 5.x or earlier

`composer update` alone will not move you to a new major version. Version 6 requires PHP 8.2.
Read the [changelog](https://github.com/AdaiasMagdiel/erlenmeyer/blob/main/CHANGELOG.md) for each
major version you skip.
