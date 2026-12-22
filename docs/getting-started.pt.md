# Início rápido

Esta página mostra tudo o que você usa no dia a dia. Ela supõe que o Erlenmeyer já está
[instalado](installation.md).

## Uma aplicação mínima

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use AdaiasMagdiel\Erlenmeyer\App;
use AdaiasMagdiel\Erlenmeyer\Request;
use AdaiasMagdiel\Erlenmeyer\Response;

$app = new App();

$app->get('/', function (Request $req, Response $res) {
    $res->withHtml('<h1>Olá</h1>');
});

$app->run();
```

Todo handler recebe a requisição, a resposta e os parâmetros da rota. Você descreve a resposta em
`$res`, e o `run()` a envia.

!!! note "Preciso chamar `send()`?"
    Não. O `run()` envia a resposta depois que o handler termina. Chamar `$res->send()` também
    funciona, mas depois disso não dá mais para mudar os headers, então um middleware que rode
    depois não consegue acrescentar nenhum.

!!! warning "Altere o `$res` que você recebeu"
    O retorno do handler é ignorado. Um `new Response()` criado dentro do handler nunca é enviado,
    a menos que você chame `send()` nele.

## Rotas e parâmetros

```php
$app->get('/usuarios', $listar);
$app->post('/usuarios', $criar);

$app->get('/usuarios/[id]', function ($req, $res, $params) {
    $res->withText("Usuário {$params->id}");
});
```

Um parâmetro casa com qualquer coisa até a próxima `/`, então valide antes de usar. Mais em
[Rotas](concepts/routing.md).

## Lendo a entrada

```php
$app->get('/busca', function ($req, $res) {
    $termo = $req->getQueryParam('q', '');       // /busca?q=php
    $agente = $req->getHeader('User-Agent');
    $res->withJson(['termo' => $termo, 'agente' => $agente]);
});

$app->post('/contato', function ($req, $res) {
    $email = $req->getFormDataParam('email');    // campo de formulário HTML
    $res->withText('Recebido');
});
```

Mais em [Requisições](concepts/requests.md).

## Escapando a saída

Nada é escapado para você. Escape todo valor vindo de fora antes de colocá-lo no HTML:

```php
$app->get('/ola/[nome]', function ($req, $res, $params) {
    $nome = htmlspecialchars($params->nome, ENT_QUOTES, 'UTF-8');
    $res->withHtml("<h1>Olá, {$nome}</h1>");
});
```

Sem isso, um visitante pode fazer a sua página executar o script dele. Veja
[Segurança](guides/security.md).

## Tipos de resposta

```php
$res->withHtml('<p>HTML</p>');
$res->withText('Texto puro');
$res->withJson(['ok' => true]);
$res->withTemplate(__DIR__ . '/templates/pagina.php', ['titulo' => 'Início']);
$res->withFile(__DIR__ . '/arquivos/relatorio.pdf');
$res->redirect('/login');
$res->setStatusCode(201)->setHeader('X-Version', '1');
```

Mais em [Respostas](concepts/responses.md) e [Templates](concepts/templates.md).

## Sessões

```php
use AdaiasMagdiel\Erlenmeyer\Session;

Session::set('user_id', 42);
$id = Session::get('user_id');

Session::flash('mensagem', 'Salvo');      // fica até ser lida uma vez
$mensagem = Session::getFlash('mensagem');
```

A sessão começa na primeira vez que você usa essa classe. Mais em [Sessões](concepts/sessions.md).

## Middleware

Código que roda em volta dos seus handlers:

```php
$exigeToken = function ($req, $res, $next, $params) {
    if ($req->getHeader('X-Token') !== getenv('API_TOKEN')) {
        $res->setStatusCode(401)->withText('Não autorizado');
        return;                       // o handler não roda
    }
    $next($req, $res, $params);
};

$app->get('/admin', $handler, [$exigeToken]);   // uma rota
$app->addMiddleware($logger);                   // todas as rotas
```

Mais em [Middleware](concepts/middleware.md).

## Erros

Uma exceção não tratada vira uma página 500 genérica e é gravada no log de erros do PHP. Durante
o desenvolvimento, mostre a mensagem:

```php
$app->setDebug(getenv('APP_ENV') === 'development');
```

Mais em [Tratamento de erros](concepts/errors.md).

## Próximo passo

Construa algo de verdade no [Tutorial](tutorial/index.md).
