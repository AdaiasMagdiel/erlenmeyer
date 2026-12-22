# Erlenmeyer

Erlenmeyer is a small PHP microframework: routing, requests, responses, sessions and a test
client. It has no configuration files, no dependency container, no ORM and no template language.
You write plain PHP and add what your application needs.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use AdaiasMagdiel\Erlenmeyer\App;

$app = new App();

$app->get('/hello/[name]', function ($req, $res, $params) {
    $res->withText("Hello, {$params->name}!");
});

$app->run();
```

## Where to start

1. [Installation](installation.md): requirements and Composer.
2. [Quickstart](getting-started.md): the whole framework in one sitting.
3. [Tutorial](tutorial/index.md): build a notes application with accounts, a database and tests.

Then use the [topics](concepts/routing.md) when you need to understand one subject well, and the
[API reference](reference/App.md) when you need an exact signature.

## What Erlenmeyer does not do

Knowing this early saves you time.

| You need                 | What to do                                                             |
| ------------------------ | ---------------------------------------------------------------------- |
| Database access          | Use PDO or any library you like. The [tutorial](tutorial/database.md) uses PDO. |
| Templates                | PHP files through [`withTemplate()`](concepts/templates.md), or a library such as Twig. |
| CSRF protection          | Turn on the included `Csrf` middleware, see [Security](guides/security.md). |
| Authentication           | Sessions or tokens, shown in [CORS and authentication](guides/handling-cors-and-auth.md). |
| Input validation         | PHP's `filter_var()` or a validation library.                          |
| Static files             | Your web server delivers them. See [Deployment](guides/deployment.md). |

## Coming from another version

Version 7 changed some behavior. Read [Upgrading](guides/upgrading.md) before you update.
