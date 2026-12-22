<?php

require __DIR__ . '/../../../vendor/autoload.php';

// Let PHP's built-in server deliver real files such as CSS.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);

$app = require __DIR__ . '/../src/app.php';
$app(__DIR__ . '/../data/notes.sqlite')->run();
