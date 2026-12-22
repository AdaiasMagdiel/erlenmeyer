<?php

use AdaiasMagdiel\Erlenmeyer\App;
use AdaiasMagdiel\Erlenmeyer\Csrf;

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/security.php';

// A factory: the web server and the tests each build their own application.
return function (string $databasePath): App {
    $db = connect($databasePath);

    $app = new App();
    $app->addMiddleware(Csrf::middleware());

    (require __DIR__ . '/auth.php')($app, $db);
    (require __DIR__ . '/notes.php')($app, $db);

    return $app;
};
