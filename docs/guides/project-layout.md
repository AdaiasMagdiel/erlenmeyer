# Organizing a project

Erlenmeyer imposes no structure. Start with one file and split when it becomes hard to find
things.

## One file

```text
project/
├── index.php
└── vendor/
```

Good for a prototype or a webhook. Serve it with `php -S localhost:8000 index.php`, and make sure
your web server never exposes `vendor/` or `.env`.

## Public folder and route files

The layout of the [tutorial](../tutorial/layout.md). Each route file returns a function that
receives the application:

```php
<?php
// src/routes/users.php
use AdaiasMagdiel\Erlenmeyer\App;

return function (App $app, PDO $db): void {
    $app->get('/users', function ($req, $res) use ($db) {
        $res->withJson($db->query('SELECT id, name FROM users')->fetchAll(PDO::FETCH_ASSOC));
    });
};
```

```php
(require __DIR__ . '/routes/users.php')($app, $db);
```

Passing dependencies as arguments avoids `global` and lets tests supply their own.

## Controllers

For many related actions, a class. Autoload it with Composer:

```json
{ "autoload": { "psr-4": { "App\\": "src/" } } }
```

```php
<?php
namespace App\Controllers;

use AdaiasMagdiel\Erlenmeyer\Request;
use AdaiasMagdiel\Erlenmeyer\Response;
use PDO;
use stdClass;

final class UserController
{
    public function __construct(private PDO $db) {}

    public function show(Request $req, Response $res, stdClass $params): void
    {
        $query = $this->db->prepare('SELECT id, name FROM users WHERE id = ?');
        $query->execute([$params->id]);
        $user = $query->fetch(PDO::FETCH_ASSOC);

        $user ? $res->withJson($user) : $res->withError(404, 'User not found');
    }
}
```

```php
$users = new App\Controllers\UserController($db);
$app->get('/users/[id]', [$users, 'show']);
```

## Configuration

Read it from the environment, in one place:

```php
$debug = getenv('APP_ENV') === 'development';
$database = getenv('DATABASE_PATH') ?: __DIR__ . '/../data/app.sqlite';
```

For `.env` files, add `vlucas/phpdotenv` with Composer.

## See also

[Testing](testing.md) · [Deployment](deployment.md)
