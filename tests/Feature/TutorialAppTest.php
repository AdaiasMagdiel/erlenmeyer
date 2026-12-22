<?php

use AdaiasMagdiel\Erlenmeyer\Csrf;
use AdaiasMagdiel\Erlenmeyer\Session;
use AdaiasMagdiel\Erlenmeyer\Testing\ErlenClient;

// Runs the application built in the documentation's tutorial.

beforeEach(function () {
    Session::has('start');
    $_SESSION = [];
    $app = require dirname(__DIR__, 2) . '/examples/notes/src/app.php';
    $this->client = new ErlenClient($app(':memory:'));
    $this->post = fn(string $uri, array $data = []) => $this->client->post($uri, [
        'form_params' => $data + ['_csrf' => Csrf::token()],
    ]);
    $this->signIn = function (string $email) {
        ($this->post)('/register', ['email' => $email, 'password' => 'long-enough']);
        return ($this->post)('/login', ['email' => $email, 'password' => 'long-enough']);
    };
});

test('notes require signing in', function () {
    $response = $this->client->get('/');

    expect($response->getStatusCode())->toBe(302)
        ->and($response->getHeaders()['Location'])->toBe('/login');
});

test('a form without the CSRF token is rejected', function () {
    $response = $this->client->post('/register', ['form_params' => ['email' => 'a@b.com']]);

    expect($response->getStatusCode())->toBe(403);
});

test('registration validates its input and refuses duplicates', function () {
    $invalid = ($this->post)('/register', ['email' => 'nope', 'password' => 'short']);
    ($this->signIn)('a@b.com');
    $duplicate = ($this->post)('/register', ['email' => 'a@b.com', 'password' => 'long-enough']);
    $wrong = ($this->post)('/login', ['email' => 'a@b.com', 'password' => 'wrong-password']);

    expect($invalid->getStatusCode())->toBe(422)
        ->and($duplicate->getBody())->toContain('already registered')
        ->and($wrong->getStatusCode())->toBe(401);
});

test('a user creates, edits and deletes a note, escaped in the page', function () {
    ($this->signIn)('a@b.com');
    ($this->post)('/notes', ['body' => '<script>x</script>']);
    $list = $this->client->get('/')->getBody();

    ($this->post)('/notes/1', ['_method' => 'PUT', 'body' => 'edited']);
    $edited = $this->client->get('/notes/1/edit')->getBody();

    ($this->post)('/notes/1', ['_method' => 'DELETE']);

    expect($list)->toContain('&lt;script&gt;')->not->toContain('<script>x')
        ->and($edited)->toContain('edited')
        ->and($this->client->get('/notes/1/edit')->getStatusCode())->toBe(404);
});

test('a user cannot touch the notes of another', function () {
    ($this->signIn)('a@b.com');
    ($this->post)('/notes', ['body' => 'private']);
    ($this->post)('/logout');
    ($this->signIn)('c@d.com');

    $read = $this->client->get('/notes/1/edit');
    $write = ($this->post)('/notes/1', ['_method' => 'PUT', 'body' => 'taken']);
    ($this->post)('/notes/1', ['_method' => 'DELETE']);
    ($this->post)('/logout');
    ($this->signIn)('a@b.com');

    expect($read->getStatusCode())->toBe(404)
        ->and($write->getStatusCode())->toBe(404)
        ->and($this->client->get('/')->getBody())->toContain('private');
});
