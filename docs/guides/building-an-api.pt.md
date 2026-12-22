# Construindo uma API

Uma pequena API JSON de tarefas, com validação e erros consistentes.

## Primeiro os erros

Uma API deve responder JSON mesmo quando algo falha ou o caminho não existe:

```php
<?php
require __DIR__ . '/../vendor/autoload.php';

use AdaiasMagdiel\Erlenmeyer\App;

$app = new App();

$app->set404Handler(fn($req, $res) => $res->withError(404, 'Não encontrado'));

$app->setExceptionHandler(Throwable::class, function ($req, $res, $e) {
    error_log((string) $e);
    $res->withError(500, 'Erro interno');
});
```

## Dados

```php
$db = new PDO('sqlite:' . __DIR__ . '/../data/tarefas.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec('CREATE TABLE IF NOT EXISTS tarefas (id INTEGER PRIMARY KEY, titulo TEXT NOT NULL)');
```

Uma variável criada fora de um handler precisa ser importada com `use`.

## Endpoints

```php
$app->get('/tarefas', function ($req, $res) use ($db) {
    $res->withJson($db->query('SELECT id, titulo FROM tarefas')->fetchAll());
});

$app->post('/tarefas', function ($req, $res) use ($db) {
    try {
        $dados = $req->getJson();
    } catch (RuntimeException) {
        $res->withError(400, 'Envie um corpo JSON válido');
        return;
    }

    $titulo = is_array($dados) && is_string($dados['titulo'] ?? null) ? trim($dados['titulo']) : '';
    if ($titulo === '') {
        $res->withError(422, 'O campo "titulo" é obrigatório');
        return;
    }

    $db->prepare('INSERT INTO tarefas (titulo) VALUES (?)')->execute([$titulo]);
    $id = (int) $db->lastInsertId();

    $res->setStatusCode(201)
        ->setHeader('Location', "/tarefas/{$id}")
        ->withJson(['id' => $id, 'titulo' => $titulo]);
});

$app->delete('/tarefas/[id]', function ($req, $res, $params) use ($db) {
    $consulta = $db->prepare('DELETE FROM tarefas WHERE id = ?');
    $consulta->execute([$params->id]);

    $consulta->rowCount()
        ? $res->setStatusCode(204)
        : $res->withError(404, 'Tarefa não encontrada');
});

$app->run();
```

## Experimente

```bash
php -S localhost:8000 -t public public/index.php
curl -X POST localhost:8000/tarefas -H "Content-Type: application/json" -d '{"titulo":"Escrever docs"}'
curl localhost:8000/tarefas
```

## Códigos de status usados aqui

| Código | Significado                          |
| ------ | ------------------------------------ |
| 200    | Sucesso com corpo                    |
| 201    | Criado, com `Location`               |
| 204    | Sucesso sem corpo                    |
| 400    | A requisição não pode ser lida       |
| 422    | Legível, mas os dados são inválidos  |
| 404    | O recurso não existe                 |

## Próximo passo

Proteja com [autenticação](handling-cors-and-auth.md) e cubra com [testes](testing.md).
