# Upgrading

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
