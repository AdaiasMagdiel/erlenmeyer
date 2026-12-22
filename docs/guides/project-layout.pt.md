# Organizando um projeto

O Erlenmeyer não impõe estrutura. Comece com um arquivo e divida quando ficar difícil achar as
coisas.

## Um arquivo

```text
projeto/
├── index.php
└── vendor/
```

Bom para um protótipo ou um webhook. Sirva com `php -S localhost:8000 index.php` e garanta que o
servidor web nunca exponha o `vendor/` ou o `.env`.

## Pasta pública e arquivos de rotas

A estrutura do [tutorial](../tutorial/layout.md). Cada arquivo de rotas devolve uma função que
recebe a aplicação:

```php
<?php
// src/routes/usuarios.php
use AdaiasMagdiel\Erlenmeyer\App;

return function (App $app, PDO $db): void {
    $app->get('/usuarios', function ($req, $res) use ($db) {
        $res->withJson($db->query('SELECT id, name FROM users')->fetchAll(PDO::FETCH_ASSOC));
    });
};
```

```php
(require __DIR__ . '/routes/usuarios.php')($app, $db);
```

Passar dependências como argumentos evita `global` e deixa os testes fornecerem as próprias.

## Controllers

Para muitas ações relacionadas, uma classe. Carregue com o Composer:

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

final class UsuarioController
{
    public function __construct(private PDO $db) {}

    public function mostrar(Request $req, Response $res, stdClass $params): void
    {
        $consulta = $this->db->prepare('SELECT id, name FROM users WHERE id = ?');
        $consulta->execute([$params->id]);
        $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

        $usuario ? $res->withJson($usuario) : $res->withError(404, 'Usuário não encontrado');
    }
}
```

```php
$usuarios = new App\Controllers\UsuarioController($db);
$app->get('/usuarios/[id]', [$usuarios, 'mostrar']);
```

## Configuração

Leia do ambiente, em um lugar só:

```php
$debug = getenv('APP_ENV') === 'development';
$banco = getenv('DATABASE_PATH') ?: __DIR__ . '/../data/app.sqlite';
```

Para arquivos `.env`, acrescente o `vlucas/phpdotenv` pelo Composer.

## Veja também

[Testes](testing.md) · [Deploy](deployment.md)
