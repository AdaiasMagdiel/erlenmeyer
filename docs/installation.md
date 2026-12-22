# Installation

## Requirements

- PHP 8.2 or newer
- The `json` and `mbstring` extensions, enabled in most installations
- [Composer](https://getcomposer.org)

## Install

In your project folder:

```bash
composer require adaiasmagdiel/erlenmeyer
```

Composer creates `vendor/autoload.php`. Require it once, at the top of your entry file.

## Check that it works

Create `index.php`:

```php
<?php
require __DIR__ . '/vendor/autoload.php';

$app = new AdaiasMagdiel\Erlenmeyer\App();
$app->get('/', fn($req, $res) => $res->withText('It works'));
$app->run();
```

Start PHP's built-in server and open <http://localhost:8000>:

```bash
php -S localhost:8000 index.php
```

Passing `index.php` at the end makes every URL go to your application. The built-in server is for
development only; see [Deployment](guides/deployment.md) for production.

## Next

Continue with the [Quickstart](getting-started.md).
