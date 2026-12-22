<?php

use AdaiasMagdiel\Erlenmeyer\App;
use AdaiasMagdiel\Erlenmeyer\Csrf;
use AdaiasMagdiel\Erlenmeyer\Request;
use AdaiasMagdiel\Erlenmeyer\Response;
use AdaiasMagdiel\Erlenmeyer\Session;

return function (App $app, PDO $db): void {
    $app->get('/register', fn(Request $req, Response $res) => view($res, 'auth/register'));
    $app->get('/login', fn(Request $req, Response $res) => view($res, 'auth/login'));

    $app->post('/register', function (Request $req, Response $res) use ($db) {
        $email = trim((string) $req->getFormDataParam('email'));
        $password = (string) $req->getFormDataParam('password');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $res->setStatusCode(422);
            return view($res, 'auth/register', ['error' => 'Use a valid e-mail and at least 8 characters.']);
        }

        try {
            $db->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)')
                ->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }
            $res->setStatusCode(422);
            return view($res, 'auth/register', ['error' => 'This e-mail is already registered.']);
        }

        Session::flash('message', 'Account created. Sign in.');
        return $res->redirect('/login');
    });

    $app->post('/login', function (Request $req, Response $res) use ($db) {
        $query = $db->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $query->execute([trim((string) $req->getFormDataParam('email'))]);
        $user = $query->fetch();

        if (!$user || !password_verify((string) $req->getFormDataParam('password'), $user['password_hash'])) {
            $res->setStatusCode(401);
            return view($res, 'auth/login', ['error' => 'Wrong e-mail or password.']);
        }

        Session::regenerate(); // a new ID after signing in prevents session fixation
        Csrf::regenerate();
        Session::set('user_id', $user['id']);
        return $res->redirect('/');
    });

    $app->post('/logout', function (Request $req, Response $res) {
        Session::destroy(); // also discards the CSRF token
        return $res->redirect('/login');
    });
};
