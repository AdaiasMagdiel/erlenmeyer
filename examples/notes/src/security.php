<?php

use AdaiasMagdiel\Erlenmeyer\Request;
use AdaiasMagdiel\Erlenmeyer\Response;
use AdaiasMagdiel\Erlenmeyer\Session;

function csrfToken(): string
{
    if (!Session::has('csrf')) {
        Session::set('csrf', bin2hex(random_bytes(32)));
    }

    return Session::get('csrf');
}

/** Rejects any request that changes data without the token from our own form. */
function csrfProtection(): Closure
{
    return function (Request $req, Response $res, callable $next, stdClass $params): void {
        if (!in_array($req->getMethod(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            $sent = $req->getFormDataParam('csrf', '');

            if (!is_string($sent) || !hash_equals(csrfToken(), $sent)) {
                $res->setStatusCode(403)->withText('Invalid CSRF token');
                return; // not calling $next() stops the request here
            }
        }

        $next($req, $res, $params);
    };
}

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
