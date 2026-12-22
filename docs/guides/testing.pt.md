# Testes

O `ErlenClient` passa requisições pela sua aplicação sem servidor, então os testes são rápidos.

## Deixe a aplicação montável

Os testes precisam da aplicação **sem** o `run()`. Devolva-a de um arquivo:

```php
<?php
// src/app.php
use AdaiasMagdiel\Erlenmeyer\App;

$app = new App();
$app->get('/ola', fn($req, $res) => $res->withJson(['mensagem' => 'Olá']));

return $app;
```

O `public/index.php` então faz `(require __DIR__ . '/../src/app.php')->run();`. O
[tutorial](../tutorial/layout.md#the-application-factory) vai além e devolve uma fábrica.

## Um primeiro teste

```bash
composer require --dev pestphp/pest
```

```php
<?php
// tests/OlaTest.php
use AdaiasMagdiel\Erlenmeyer\Testing\ErlenClient;

test('diz olá', function () {
    $client = new ErlenClient(require __DIR__ . '/../src/app.php');

    $response = $client->get('/ola');

    expect($response->getStatusCode())->toBe(200)
        ->and($response->getJson())->toBe(['mensagem' => 'Olá']);
});
```

```bash
vendor/bin/pest
```

O PHPUnit funciona do mesmo jeito, com as asserções dele.

## Enviando coisas

```php
$client->get('/busca', ['query' => ['q' => 'php']]);
$client->post('/usuarios', ['json' => ['nome' => 'Ada']]);
$client->post('/login', ['form_params' => ['email' => 'a@b.com']]);
$client->get('/eu', ['headers' => ['Authorization' => 'Bearer t']]);
$client->post('/hook', ['body' => '<xml/>', 'headers' => ['Content-Type' => 'text/xml']]);
$client->withHeaders(['Accept' => 'application/json']);   // em todas as próximas
```

## Conferindo a resposta

```php
$response->getStatusCode();
$response->getBody();
$response->getJson();
$response->getHeaders()['Location'] ?? null;
$response->getCookies();
```

## Sessões entre testes

As requisições de um teste compartilham o `$_SESSION`, então o login se mantém. Cada cliente
também guarda os cookies que recebe e os devolve; veja com `getCookieJar()`, descarte com
`clearCookies()`, ou envie um com a opção `cookies`. Limpe a sessão para um teste não afetar o
outro:

```php
beforeEach(function () {
    AdaiasMagdiel\Erlenmeyer\Session::has('start');   // garante que ela existe
    $_SESSION = [];
});
```

## Erros

Um teste de página de erro vê o que o visitante vê, sem a mensagem. Para saber por que um teste
recebeu 500, chame `$app->setDebug()` no teste, ou leia o log.

## O que difere de um servidor real

Warnings viram exceções, como em um servidor real. O `ErlenClient` chama `App::handle()`, não
`run()`: headers de verdade não são enviados e erros fatais não são capturados. Confira manualmente os fluxos importantes em um navegador.

## Veja também

[Testes do tutorial](../tutorial/tests.md) · [Referência do ErlenClient](../reference/Testing/ErlenClient.md)
