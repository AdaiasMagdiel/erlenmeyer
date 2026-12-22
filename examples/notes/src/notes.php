<?php

use AdaiasMagdiel\Erlenmeyer\App;
use AdaiasMagdiel\Erlenmeyer\Request;
use AdaiasMagdiel\Erlenmeyer\Response;
use AdaiasMagdiel\Erlenmeyer\Session;

return function (App $app, PDO $db): void {
    // Always filter by owner: the ID in the URL can be anything the client types.
    $find = function (string $id) use ($db): array|false {
        $query = $db->prepare('SELECT id, body FROM notes WHERE id = ? AND user_id = ?');
        $query->execute([$id, Session::get('user_id')]);
        return $query->fetch();
    };

    $app->group('', function () use ($app, $db, $find) {
        $app->get('/', function (Request $req, Response $res) use ($db) {
            $query = $db->prepare('SELECT id, body FROM notes WHERE user_id = ? ORDER BY id DESC');
            $query->execute([Session::get('user_id')]);

            return view($res, 'notes/index', ['notes' => $query->fetchAll()]);
        });

        $app->post('/notes', function (Request $req, Response $res) use ($db) {
            $body = trim((string) $req->getFormDataParam('body'));

            if ($body === '') {
                Session::flash('message', 'A note cannot be empty.');
                return $res->redirect('/');
            }

            $db->prepare('INSERT INTO notes (user_id, body) VALUES (?, ?)')
                ->execute([Session::get('user_id'), $body]);
            return $res->redirect('/');
        });

        $app->get('/notes/[id]/edit', function (Request $req, Response $res, stdClass $params) use ($find) {
            $note = $find($params->id);

            return $note
                ? view($res, 'notes/edit', ['note' => $note])
                : $res->setStatusCode(404)->withText('Note not found');
        });

        $app->put('/notes/[id]', function (Request $req, Response $res, stdClass $params) use ($db, $find) {
            if (!$find($params->id)) {
                return $res->setStatusCode(404)->withText('Note not found');
            }

            $db->prepare('UPDATE notes SET body = ? WHERE id = ?')
                ->execute([trim((string) $req->getFormDataParam('body')), $params->id]);
            return $res->redirect('/');
        });

        $app->delete('/notes/[id]', function (Request $req, Response $res, stdClass $params) use ($db) {
            $db->prepare('DELETE FROM notes WHERE id = ? AND user_id = ?')
                ->execute([$params->id, Session::get('user_id')]);
            return $res->redirect('/');
        });
    }, [loginRequired()]);
};
