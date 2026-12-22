# Erlenmeyer

Erlenmeyer é um microframework PHP pequeno: rotas, requisições, respostas, sessões e um cliente
de testes. Não tem arquivos de configuração, contêiner de dependências, ORM nem linguagem de
templates. Você escreve PHP puro e acrescenta o que a sua aplicação precisar.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use AdaiasMagdiel\Erlenmeyer\App;

$app = new App();

$app->get('/ola/[nome]', function ($req, $res, $params) {
    $res->withText("Olá, {$params->nome}!");
});

$app->run();
```

## Por onde começar

1. [Instalação](installation.md): requisitos e Composer.
2. [Início rápido](getting-started.md): o framework inteiro de uma vez.
3. [Tutorial](tutorial/index.md): construa uma aplicação de notas com contas, banco de dados e testes.

Depois use os [tópicos](concepts/routing.md) para entender um assunto a fundo, e a
[referência da API](reference/App.md) quando precisar de uma assinatura exata.

## O que o Erlenmeyer não faz

Saber disso cedo economiza tempo.

| Você precisa de           | O que fazer                                                              |
| ------------------------- | ------------------------------------------------------------------------ |
| Acesso a banco de dados   | Use PDO ou a biblioteca que quiser. O [tutorial](tutorial/database.md) usa PDO. |
| Templates                 | Arquivos PHP com [`withTemplate()`](concepts/templates.md), ou uma biblioteca como o Twig. |
| Proteção contra CSRF      | Escreva um middleware curto, mostrado em [Segurança](guides/security.md). |
| Autenticação              | Sessões ou tokens, em [CORS e autenticação](guides/handling-cors-and-auth.md). |
| Validação de entrada      | `filter_var()` do PHP ou uma biblioteca de validação.                    |
| Arquivos estáticos        | Seu servidor web os entrega. Veja [Deploy](guides/deployment.md).        |

## Vindo de outra versão

A versão 7 mudou alguns comportamentos. Leia [Atualizando](guides/upgrading.md) antes de atualizar.
