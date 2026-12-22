<?php

use AdaiasMagdiel\Erlenmeyer\App;
use AdaiasMagdiel\Erlenmeyer\Csrf;
use AdaiasMagdiel\Erlenmeyer\Session;
use AdaiasMagdiel\Erlenmeyer\Testing\ErlenClient;

beforeEach(function () {
    Session::has('start');
    $_SESSION = [];
    $app = new App();
    $app->addMiddleware(Csrf::middleware(['/webhook', '/api/*']));
    foreach (['/form', '/webhook', '/api/things'] as $path) {
        $app->any($path, fn($req, $res) => $res->withText('ok'));
    }
    $this->client = new ErlenClient($app);
});

test('safe methods need no token', function () {
    expect($this->client->get('/form')->getStatusCode())->toBe(200);
});

test('a change without the right token is refused', function (array $options) {
    Csrf::token();

    expect($this->client->post('/form', $options)->getStatusCode())->toBe(403)
        ->and($this->client->delete('/form', $options)->getStatusCode())->toBe(403);
})->with([
    'none' => [[]],
    'wrong' => [['form_params' => ['_csrf' => 'wrong']]],
    'array' => [['form_params' => ['_csrf' => ['x']]]],
]);

test('the token is accepted from the field or the header', function () {
    $token = Csrf::token();

    expect($this->client->post('/form', ['form_params' => ['_csrf' => $token]])->getStatusCode())->toBe(200)
        ->and($this->client->post('/form', ['headers' => ['X-CSRF-Token' => $token]])->getStatusCode())->toBe(200)
        ->and(Csrf::field())->toContain('name="_csrf" value="' . $token . '"');
});

test('excepted paths are not checked', function () {
    expect($this->client->post('/webhook')->getStatusCode())->toBe(200)
        ->and($this->client->post('/api/things')->getStatusCode())->toBe(200);
});

test('regenerate replaces the token', function () {
    $old = Csrf::token();
    Csrf::regenerate();

    expect(Csrf::token())->not->toBe($old);
});
