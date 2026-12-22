# Building an API

A small JSON API for tasks, with validation and consistent errors.

## Errors first

An API should answer JSON even when something fails or the path is unknown:

```php
<?php
require __DIR__ . '/../vendor/autoload.php';

use AdaiasMagdiel\Erlenmeyer\App;

$app = new App();

$app->set404Handler(fn($req, $res) => $res->withError(404, 'Not found'));

$app->setExceptionHandler(Throwable::class, function ($req, $res, $e) {
    error_log((string) $e);
    $res->withError(500, 'Internal error');
});
```

## Data

```php
$db = new PDO('sqlite:' . __DIR__ . '/../data/tasks.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec('CREATE TABLE IF NOT EXISTS tasks (id INTEGER PRIMARY KEY, title TEXT NOT NULL)');
```

A variable created outside a handler must be imported with `use`.

## Endpoints

```php
$app->get('/tasks', function ($req, $res) use ($db) {
    $res->withJson($db->query('SELECT id, title FROM tasks')->fetchAll());
});

$app->post('/tasks', function ($req, $res) use ($db) {
    try {
        $data = $req->getJson();
    } catch (RuntimeException) {
        $res->withError(400, 'Send a valid JSON body');
        return;
    }

    $title = is_array($data) && is_string($data['title'] ?? null) ? trim($data['title']) : '';
    if ($title === '') {
        $res->withError(422, 'The "title" field is required');
        return;
    }

    $db->prepare('INSERT INTO tasks (title) VALUES (?)')->execute([$title]);
    $id = (int) $db->lastInsertId();

    $res->setStatusCode(201)
        ->setHeader('Location', "/tasks/{$id}")
        ->withJson(['id' => $id, 'title' => $title]);
});

$app->delete('/tasks/[id]', function ($req, $res, $params) use ($db) {
    $query = $db->prepare('DELETE FROM tasks WHERE id = ?');
    $query->execute([$params->id]);

    $query->rowCount()
        ? $res->setStatusCode(204)
        : $res->withError(404, 'Task not found');
});

$app->run();
```

## Try it

```bash
php -S localhost:8000 -t public public/index.php
curl -X POST localhost:8000/tasks -H "Content-Type: application/json" -d '{"title":"Write docs"}'
curl localhost:8000/tasks
```

## Status codes used here

| Code | Meaning                            |
| ---- | ---------------------------------- |
| 200  | Success with a body                |
| 201  | Created, with `Location`           |
| 204  | Success without a body             |
| 400  | The request cannot be read         |
| 422  | Readable, but the data is invalid  |
| 404  | No such resource                   |

## Next

Protect it with [authentication](handling-cors-and-auth.md), and cover it with
[tests](testing.md).
