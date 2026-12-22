# Testing

`ErlenClient` runs requests through your application without a server, so tests are fast.

## Make the application buildable

Tests need the application **without** `run()`. Return it from a file:

```php
<?php
// src/app.php
use AdaiasMagdiel\Erlenmeyer\App;

$app = new App();
$app->get('/hello', fn($req, $res) => $res->withJson(['message' => 'Hello']));

return $app;
```

`public/index.php` then does `(require __DIR__ . '/../src/app.php')->run();`. The
[tutorial](../tutorial/layout.md#the-application-factory) goes further and returns a factory.

## A first test

```bash
composer require --dev pestphp/pest
```

```php
<?php
// tests/HelloTest.php
use AdaiasMagdiel\Erlenmeyer\Testing\ErlenClient;

test('says hello', function () {
    $client = new ErlenClient(require __DIR__ . '/../src/app.php');

    $response = $client->get('/hello');

    expect($response->getStatusCode())->toBe(200)
        ->and($response->getJson())->toBe(['message' => 'Hello']);
});
```

```bash
vendor/bin/pest
```

PHPUnit works the same way with its own assertions.

## Sending things

```php
$client->get('/search', ['query' => ['q' => 'php']]);
$client->post('/users', ['json' => ['name' => 'Ada']]);
$client->post('/login', ['form_params' => ['email' => 'a@b.com']]);
$client->get('/me', ['headers' => ['Authorization' => 'Bearer t']]);
$client->post('/hook', ['body' => '<xml/>', 'headers' => ['Content-Type' => 'text/xml']]);
$client->withHeaders(['Accept' => 'application/json']);   // every later request
```

## Checking the answer

```php
$response->getStatusCode();
$response->getBody();
$response->getJson();
$response->getHeaders()['Location'] ?? null;
$response->getCookies();
```

## Sessions between tests

Requests of one test share `$_SESSION`, so signing in carries over. Each client also keeps the
cookies it receives and sends them back; see them with `getCookieJar()`, drop them with
`clearCookies()`, or send one with the `cookies` option. Clear the session so tests do not affect
each other:

```php
beforeEach(function () {
    AdaiasMagdiel\Erlenmeyer\Session::has('start');   // makes sure it exists
    $_SESSION = [];
});
```

## Errors

A test of an error page sees what a visitor sees, without the message. To see why a test got a
500, call `$app->setDebug()` in the test, or read the log.

## What differs from a real server

Warnings become exceptions, as on a real server. `ErlenClient` calls `App::handle()`, not
`run()`: real headers are not sent and fatal errors are not caught. Keep one manual check of important flows in a browser.

## See also

[Tutorial tests](../tutorial/tests.md) · [ErlenClient reference](../reference/Testing/ErlenClient.md)
