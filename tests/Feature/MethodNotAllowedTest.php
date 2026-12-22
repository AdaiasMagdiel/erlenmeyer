<?php

use AdaiasMagdiel\Erlenmeyer\App;
use AdaiasMagdiel\Erlenmeyer\Testing\ErlenClient;

beforeEach(function () {
    $this->app = new App();
    $this->app->get('/users/[id]', fn($req, $res) => $res->withText('get'));
    $this->app->delete('/users/[id]', fn($req, $res) => $res->withText('delete'));
    $this->client = new ErlenClient($this->app);
});

test('a path with routes for other methods answers 405 and lists them', function () {
    $response = $this->client->post('/users/1');

    expect($response->getStatusCode())->toBe(405)
        ->and($response->getHeaders()['Allow'])->toBe('GET, HEAD, DELETE')
        ->and($this->client->post('/nothing')->getStatusCode())->toBe(404);
});

test('the 405 handler can be replaced and global middleware runs before it', function () {
    $this->app->set405Handler(fn($req, $res) => $res->withText('custom'));
    $this->app->addMiddleware(function ($req, $res, $next, $params) {
        if ($req->getMethod() === 'OPTIONS') {
            $res->setStatusCode(204);
            return;
        }
        $next($req, $res, $params);
    });

    $custom = $this->client->post('/users/1');

    expect($custom->getStatusCode())->toBe(405)
        ->and($custom->getBody())->toBe('custom')
        ->and($this->client->options('/users/1')->getStatusCode())->toBe(204);
});

test('a fallback handler still receives every unmatched request', function () {
    $this->app->setFallbackHandler(fn($req, $res) => $res->withText('fallback'));

    $response = $this->client->post('/users/1');

    expect($response->getStatusCode())->toBe(200)
        ->and($response->getBody())->toBe('fallback');
});
