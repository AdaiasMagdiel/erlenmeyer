# CORS e autenticação

## CORS

O navegador impede o JavaScript de uma origem (`https://app.exemplo.com`) de ler respostas de
outra (`https://api.exemplo.com`), a menos que a API permita. Você só precisa de CORS nesse caso.
Não é autenticação: programas que não são navegadores ignoram.

Em requisições com corpo JSON ou header `Authorization`, o navegador manda antes um `OPTIONS`, o
*preflight*. Um middleware global o responde, porque o middleware global também roda em caminhos
sem rota `OPTIONS`:

```php
$app->addMiddleware(function ($req, $res, $next, $params) {
    $res->setCORS([
        'origin' => ['https://app.exemplo.com', 'http://localhost:5173'],
        'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
        'headers' => ['Content-Type', 'Authorization'],
        'max_age' => 86400,
    ], $req->getHeader('Origin'));

    if ($req->getMethod() === 'OPTIONS') {
        $res->setStatusCode(204);
        return;
    }

    $next($req, $res, $params);
});
```

`'origin' => '*'` libera qualquer site. Serve para dados públicos, e o navegador recusa essa opção
junto com `'credentials' => true`, necessária só se o navegador precisar mandar cookies. Com `'*'`, o header de credenciais não
é enviado e uma linha vai para o log.

!!! warning
    Um [fallback handler](../concepts/routing.md#unknown-paths) pula o middleware global, então
    deixaria os preflights sem resposta.

## Como autenticar

| Cliente                                 | Use                                         |
| --------------------------------------- | ------------------------------------------- |
| Páginas geradas pela sua aplicação      | [Sessões](../concepts/sessions.md) e tokens CSRF |
| Scripts, aplicativos, outros servidores | Um token no header `Authorization`          |

## Autenticação por token

Grave só o hash de cada token, para um banco vazado não vazar o acesso:

```php
$exigeToken = function ($req, $res, $next, $params) use ($db) {
    if (!preg_match('/^Bearer (\S+)$/', $req->getHeader('Authorization') ?? '', $achado)) {
        $res->setHeader('WWW-Authenticate', 'Bearer')->withError(401, 'Token ausente');
        return;
    }

    $consulta = $db->prepare('SELECT id, name FROM users WHERE token_hash = ?');
    $consulta->execute([hash('sha256', $achado[1])]);
    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        $res->withError(401, 'Token inválido');
        return;
    }

    $params->usuario = $usuario;
    $next($req, $res, $params);
};

$app->get('/eu', fn($req, $res, $params) => $res->withJson($params->usuario), [$exigeToken]);
```

Crie tokens com `bin2hex(random_bytes(32))` e mostre cada um uma única vez. Registre o middleware
de CORS como global e a autenticação por rota ou grupo, para os preflights, que não levam token,
não serem recusados.

O **Apache** pode descartar o header `Authorization`. Se acontecer, acrescente `CGIPassAuth On` à
configuração.

Para JWT, adicione uma biblioteca mantida, como `firebase/php-jwt`, e confira dentro do mesmo tipo
de middleware.

## Veja também

[Middleware](../concepts/middleware.md) · [Segurança](security.md)
