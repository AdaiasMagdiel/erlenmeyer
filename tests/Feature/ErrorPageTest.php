<?php

use AdaiasMagdiel\Erlenmeyer\App;
use AdaiasMagdiel\Erlenmeyer\Testing\ErlenClient;

beforeEach(function () {
    $this->log = tempnam(sys_get_temp_dir(), 'erlen');
    $this->previousLog = ini_set('error_log', $this->log);

    $this->app = new App();
    $this->app->get('/boom', fn() => throw new RuntimeException('secret <detail>'));
});

afterEach(function () {
    ini_set('error_log', $this->previousLog);
    unlink($this->log);
});

test('default error page hides the message and logs it', function () {
    $response = (new ErlenClient($this->app))->get('/boom');

    expect($response->getStatusCode())->toBe(500)
        ->and($response->getBody())->not->toContain('secret')
        ->and(file_get_contents($this->log))->toContain('secret <detail>');
});

test('debug mode shows the escaped message', function () {
    $this->app->setDebug();

    $response = (new ErlenClient($this->app))->get('/boom');

    expect($response->getBody())->toContain('secret &lt;detail&gt;');
});

test('a failing exception handler does not crash the request', function () {
    $this->app->setExceptionHandler(RuntimeException::class, fn() => throw new LogicException('handler broke'));

    ob_start();
    $this->app->handle(new AdaiasMagdiel\Erlenmeyer\Request(['REQUEST_URI' => '/boom']), new AdaiasMagdiel\Erlenmeyer\Response());
    $output = ob_get_clean();

    expect($output)->toBe('Unexpected error.')
        ->and(file_get_contents($this->log))->toContain('handler broke')->toContain('secret <detail>');
});
