# Instalação

## Requisitos

- PHP 8.2 ou mais novo
- As extensões `json` e `mbstring`, ativas na maioria das instalações
- [Composer](https://getcomposer.org)

## Instalar

Na pasta do projeto:

```bash
composer require adaiasmagdiel/erlenmeyer
```

O Composer cria o `vendor/autoload.php`. Inclua-o uma vez, no topo do seu arquivo de entrada.

## Confira se funciona

Crie o `index.php`:

```php
<?php
require __DIR__ . '/vendor/autoload.php';

$app = new AdaiasMagdiel\Erlenmeyer\App();
$app->get('/', fn($req, $res) => $res->withText('Funcionou'));
$app->run();
```

Suba o servidor embutido do PHP e abra <http://localhost:8000>:

```bash
php -S localhost:8000 index.php
```

O `index.php` no final faz todas as URLs passarem pela sua aplicação. O servidor embutido é só
para desenvolvimento; para produção veja [Deploy](guides/deployment.md).

## Próximo passo

Siga para o [Início rápido](getting-started.md).
