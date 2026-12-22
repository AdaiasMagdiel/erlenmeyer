<?php

use AdaiasMagdiel\Erlenmeyer\App;
use AdaiasMagdiel\Erlenmeyer\Request;
use AdaiasMagdiel\Erlenmeyer\Response;

test('app run converts PHP warnings to ErrorException', function () {
    $app = new App();
    $app->get('/', function () {
        trigger_error('Test Warning', E_USER_WARNING);
    });
    $app->setExceptionHandler(ErrorException::class, function (Request $req, Response $res, Throwable $e) {
        $res->withText('Caught: ' . $e->getMessage());
    });
    // The test runner lowers error_reporting, which the handler honors.
    $previousReporting = error_reporting(E_ALL);
    try {
        ob_start();
        $app->run();
        $output = ob_get_clean();
    } finally {
        error_reporting($previousReporting);
    }
    expect($output)->toBe('Caught: Test Warning');
});

test('app run does not throw for silenced, unreported or deprecation errors', function (int $reporting, Closure $trigger) {
    $app = new App();
    $app->get('/', function (Request $req, Response $res) use ($trigger) {
        $trigger();
        return $res->withText('OK');
    });
    $previousReporting = error_reporting($reporting);
    $previousLog = ini_set('log_errors', '0');
    $previousDisplay = ini_set('display_errors', '0');
    try {
        ob_start();
        $app->run();
        $output = ob_get_clean();
    } finally {
        error_reporting($previousReporting);
        ini_set('log_errors', $previousLog);
        ini_set('display_errors', $previousDisplay);
    }
    expect($output)->toBe('OK');
})->with([
    'silenced with @' => [E_ALL, fn() => @trigger_error('x', E_USER_WARNING)],
    'excluded by error_reporting' => [E_ALL & ~E_USER_NOTICE, fn() => trigger_error('x', E_USER_NOTICE)],
    'deprecation' => [E_ALL, fn() => trigger_error('x', E_USER_DEPRECATED)],
]);

test('app handle catches exceptions thrown during routing matching', function () {
    $app = new App();
    $app->setDebug();
    $app->get('/', function () {
        throw new Exception("Route Logic Fail");
    });
    $req = new Request(['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/']);
    $res = new Response();
    $finalRes = $app->handle($req, $res);
    expect($finalRes->getStatusCode())->toBe(500)
        ->and($finalRes->getBody())->toContain('Error: Route Logic Fail');
});
