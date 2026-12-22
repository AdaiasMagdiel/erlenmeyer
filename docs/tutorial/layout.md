# 1. Project layout

```text
notes/
├── public/            the only folder the web server exposes
│   ├── index.php      entry point
│   └── style.css
├── src/
│   ├── app.php        builds the application
│   ├── database.php
│   ├── schema.sql
│   ├── helpers.php
│   ├── security.php   middleware
│   ├── auth.php       routes for accounts
│   └── notes.php      routes for notes
├── templates/
└── data/              the SQLite file, never exposed
```

Erlenmeyer does not require any layout. This one has a reason: only `public/` is reachable from
the browser, so your source code, templates and database cannot be downloaded.

!!! note "Using your own project"
    Install the package with `composer require adaiasmagdiel/erlenmeyer` and change the
    `require` of `vendor/autoload.php` below to `__DIR__ . '/../vendor/autoload.php'`. The
    repository version points higher because it uses the framework's own `vendor` folder.

## The entry point

```php
--8<-- "examples/notes/public/index.php"
```

`session_set_cookie_params()` runs before any session starts. `httponly` keeps JavaScript away
from the session cookie, and `samesite` stops most cross-site form posts from carrying it. Add
`'secure' => true` when you serve the site over HTTPS.

## The application factory

```php
--8<-- "examples/notes/src/app.php"
```

Instead of creating `$app` globally, this file returns a function that builds it. The web server
passes a real database file; the tests pass `:memory:`, an empty database for each test.

**Alternative:** a single `index.php` with all routes is fine for a few routes. Split it when you
start scrolling to find things.

Next: [Database](database.md).
