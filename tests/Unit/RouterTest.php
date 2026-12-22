<?php

use AdaiasMagdiel\Erlenmeyer\Router;

beforeEach(function () {
    $this->router = new Router();
});
test('router throws exception for invalid HTTP method', function () {
    expect(fn() => $this->router->add('INVALID_METHOD', '/test', fn() => null))
        ->toThrow(InvalidArgumentException::class, 'Invalid HTTP method');
});
test('router matches URI ignoring query strings manually passed', function () {
    $this->router->add('GET', '/test', fn() => 'matched');
    $match = $this->router->match('GET', '/test/');
    expect($match)->not->toBeNull()
        ->and($match['type'])->toBe('route');
});
test('router returns null for unknown method', function () {
    $this->router->add('GET', '/test', fn() => null);
    $match = $this->router->match('POST', '/test');
    expect($match)->toBeNull();
});
test('router returns null for unknown route', function () {
    $this->router->add('GET', '/test', fn() => null);
    $match = $this->router->match('GET', '/other');
    expect($match)->toBeNull();
});
test('router extracts multiple parameters', function () {
    $this->router->add('GET', '/files/[folder]/[file]', fn() => null);
    $match = $this->router->match('GET', '/files/docs/report-2024');
    expect($match)->not->toBeNull()
        ->and($match['params']->folder)->toBe('docs')
        ->and($match['params']->file)->toBe('report-2024');
});
test('router handles permanent vs temporary redirects', function () {
    $this->router->redirect('/perm', '/new-perm', true);
    $this->router->redirect('/temp', '/new-temp', false);
    $permMatch = $this->router->match('GET', '/perm');
    expect($permMatch['type'])->toBe('redirect')
        ->and($permMatch['status'])->toBe(301);
    $tempMatch = $this->router->match('GET', '/temp');
    expect($tempMatch['type'])->toBe('redirect')
        ->and($tempMatch['status'])->toBe(302);
});
test('router redirect normalizes trailing slashes on source uri', function () {
    // Registra com barra no final
    $this->router->redirect('/source/', '/target');

    // Acessa sem barra
    $match = $this->router->match('GET', '/source');

    expect($match)->not->toBeNull()
        ->and($match['type'])->toBe('redirect')
        ->and($match['to'])->toBe('/target');
});

// -------------------------------------------------------------------------
// Static route optimisation
// -------------------------------------------------------------------------

test('router matches static route without regex', function () {
    $this->router->add('GET', '/about', fn() => null);
    $match = $this->router->match('GET', '/about');
    expect($match)->not->toBeNull()
        ->and($match['type'])->toBe('route')
        ->and($match['params'])->toBeObject();
});

test('router static route returns empty params object', function () {
    $this->router->add('GET', '/contact', fn() => null);
    $match = $this->router->match('GET', '/contact');
    expect((array) $match['params'])->toBe([]);
});

test('router does not match static route for different method', function () {
    $this->router->add('GET', '/page', fn() => null);
    expect($this->router->match('POST', '/page'))->toBeNull();
});

// -------------------------------------------------------------------------
// Dynamic route prefix index
// -------------------------------------------------------------------------

test('router matches dynamic route from correct prefix group', function () {
    $this->router->add('GET', '/users/[id]', fn() => null);
    $this->router->add('GET', '/posts/[slug]', fn() => null);
    $match = $this->router->match('GET', '/posts/hello-world');
    expect($match)->not->toBeNull()
        ->and($match['params']->slug)->toBe('hello-world');
});

test('router does not match dynamic route from wrong prefix group', function () {
    $this->router->add('GET', '/users/[id]', fn() => null);
    expect($this->router->match('GET', '/posts/123'))->toBeNull();
});

test('router matches dynamic route with dynamic first segment', function () {
    $this->router->add('GET', '/[type]/info', fn() => null);
    $match = $this->router->match('GET', '/products/info');
    expect($match)->not->toBeNull()
        ->and($match['params']->type)->toBe('products');
});

test('router params accept any character but a slash, already decoded', function (string $uri, string $expected) {
    $router = new Router();
    $router->add('GET', '/users/[id]', fn() => null);

    expect($router->match('GET', $uri)['params']->id)->toBe($expected);
})->with([
    ['/users/a@b.com', 'a@b.com'],
    ['/users/jo%C3%A3o', 'joão'],
    ['/users/a%20b', 'a b'],
    ['/users/..%2F..%2Fetc', '..%2F..%2Fetc'],
]);

test('router supports placeholders inside a segment', function () {
    $router = new Router();
    $router->add('GET', '/file-[id].[ext]', fn() => null);
    $params = $router->match('GET', '/file-7.pdf')['params'];

    expect($params->id)->toBe('7')
        ->and($params->ext)->toBe('pdf')
        ->and($router->match('GET', '/file-d'))->toBeNull()
        ->and($router->match('GET', '/file-7Xpdf'))->toBeNull();
});

test('router matches accented routes requested percent-encoded', function () {
    $router = new Router();
    $router->add('GET', '/ação', fn() => null);
    $router->add('GET', '/ação/[id]', fn() => null);

    expect($router->match('GET', '/a%C3%A7%C3%A3o'))->not->toBeNull()
        ->and($router->match('GET', '/a%C3%A7%C3%A3o/1'))->not->toBeNull();
});

test('router rejects a null byte', function () {
    $router = new Router();
    $router->add('GET', '/users/[id]', fn() => null);

    expect($router->match('GET', '/users/a%00'))->toBeNull();
});

test('router answers HEAD with the GET route unless HEAD has its own', function () {
    $router = new Router();
    $router->add('GET', '/a', fn() => 'get');
    $router->add('GET', '/b/[id]', fn() => 'get');
    $router->add('HEAD', '/a', fn() => 'head');

    expect($router->match('HEAD', '/a')['handler']())->toBe('head')
        ->and($router->match('HEAD', '/b/1')['handler']())->toBe('get')
        ->and($router->match('HEAD', '/c'))->toBeNull();
});
