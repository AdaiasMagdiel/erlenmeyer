<?php

use AdaiasMagdiel\Erlenmeyer\Request;
use AdaiasMagdiel\Erlenmeyer\Response;
use AdaiasMagdiel\Erlenmeyer\Session;

/** Lets only signed-in users through. */
function loginRequired(): Closure
{
    return function (Request $req, Response $res, callable $next, stdClass $params): void {
        if (!Session::has('user_id')) {
            $res->redirect('/login');
            return;
        }

        $next($req, $res, $params);
    };
}
