# Middleware

Um middleware é uma função que roda em volta de um handler. Use para o que várias rotas
compartilham: autenticação, logs, headers, conferência de CSRF.

```php
$cronometro = function ($req, $res, callable $next, $params) {
    $inicio = microtime(true);         // antes do handler

    $next($req, $res, $params);        // o resto da cadeia

    $res->setHeader('X-Time', (string) (microtime(true) - $inicio));   // depois
};
```

A assinatura é `function (Request $req, Response $res, callable $next, stdClass $params): void`.

O código depois do `$next()` ainda pode mudar headers porque nada foi enviado. Se um handler
chamar `send()` por conta própria, deixa de poder.

## Aplicando

```php
$app->addMiddleware($cronometro);                          // todas as rotas
$app->get('/conta', $handler, [$exigeLogin]);              // uma rota
$app->group('/admin', $registrarRotas, [$exigeAdmin]);     // um grupo
```

`addMiddleware()` vale para todas as rotas, inclusive as registradas antes da chamada.

## Interrompendo a requisição

Não chame o `$next()`:

```php
$exigeLogin = function ($req, $res, $next, $params) {
    if (!\AdaiasMagdiel\Erlenmeyer\Session::has('user_id')) {
        $res->redirect('/login');
        return;
    }
    $next($req, $res, $params);
};
```

## Ordem

Primeiro os globais, depois os grupos de fora para dentro, depois os da rota, cada um na ordem em
que foi informado. Com `addMiddleware($a)`, `addMiddleware($b)` e uma rota com `[$c]`:

```text
a antes → b antes → c antes → handler → c depois → b depois → a depois
```

## Passando dados para o handler

`$params` é um objeto que desce pela cadeia:

```php
$carregaUsuario = function ($req, $res, $next, $params) use ($usuarios) {
    $params->usuario = $usuarios->porToken($req->getHeader('Authorization'));
    $next($req, $res, $params);
};
```

Sempre passe ao `$next()` o `$params` que você recebeu. Um objeto novo apagaria os parâmetros da
rota.

Um parâmetro de rota com o mesmo nome (`/posts/[usuario]`) seria sobrescrito, então use nomes
diferentes.

## Middleware com opções

Escreva uma função que devolve o middleware:

```php
function exigePapel(string $papel): Closure
{
    return function ($req, $res, $next, $params) use ($papel) {
        if (\AdaiasMagdiel\Erlenmeyer\Session::get('papel') !== $papel) {
            $res->setStatusCode(403)->withText('Proibido');
            return;
        }
        $next($req, $res, $params);
    };
}

$app->get('/admin', $handler, [exigePapel('admin')]);
```

Um objeto com `__invoke()` funciona do mesmo jeito e serve para middleware com várias
dependências.

## Quando o middleware não roda

| Situação              | Middleware global roda? |
| --------------------- | ----------------------- |
| Uma rota casa         | Sim                     |
| Handler de 404        | Sim                     |
| Fallback handler      | Não                     |
| `$app->redirect()`    | Não                     |

Middleware de rota e de grupo só rodam quando a rota casa.

## Veja também

[CORS e autenticação](../guides/handling-cors-and-auth.md) · [Segurança](../guides/security.md) ·
[Rotas](routing.md)
