<?php

use AdaiasMagdiel\Erlenmeyer\Response;
use AdaiasMagdiel\Erlenmeyer\Session;

/** Escapes a value before it goes into HTML. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Renders a page inside the shared layout. */
function view(Response $res, string $name, array $data = []): Response
{
    $templates = __DIR__ . '/../templates';
    $content = (new Response())->withTemplate("{$templates}/{$name}.php", $data)->getBody();

    return $res->withTemplate("{$templates}/layout.php", [
        'content' => $content,
        'message' => Session::getFlash('message'),
        'userId' => Session::get('user_id'),
    ]);
}
