# Rotas

Uma rota liga um método HTTP e um caminho a uma função.

```php
$app->get('/sobre', function ($req, $res, $params) {
    $res->withText('Sobre nós');
});
```

O handler pode ser qualquer callable: uma closure, o nome de uma função, `[$objeto, 'metodo']`
ou um objeto invocável. Para controllers, veja
[Organizando um projeto](../guides/project-layout.md).

## Métodos

```php
$app->get('/usuarios', $listar);
$app->post('/usuarios', $criar);
$app->put('/usuarios/[id]', $substituir);
$app->patch('/usuarios/[id]', $atualizar);
$app->delete('/usuarios/[id]', $remover);
$app->options('/usuarios', $preflight);
$app->head('/usuarios', $headers);

$app->match(['GET', 'POST'], '/contato', $contato);   // vários
$app->any('/webhook', $webhook);                      // todos
```

`GET` também responde `HEAD`, a menos que você registre uma rota `HEAD` para o mesmo caminho.

Um caminho que só existe para outros métodos responde **405** com o header `Allow`. Troque a página
com `set405Handler()`. O middleware global roda antes dela.

## Parâmetros

Nomes entre colchetes capturam parte do caminho:

```php
$app->get('/posts/[ano]/[slug]', function ($req, $res, $params) {
    $res->withJson(['ano' => $params->ano, 'slug' => $params->slug]);
});

$app->get('/relatorios/relatorio-[ano].pdf', $baixar);   // dentro de um trecho
```

Um parâmetro casa com qualquer caractere exceto `/` e chega decodificado da URL. Tudo fora dos
colchetes é texto literal. Uma barra codificada (`%2F`) continua codificada.

### Validando parâmetros

Não existem regras de tipo como `[id:int]`. Confira o valor no handler:

```php
$app->get('/usuarios/[id]', function ($req, $res, $params) {
    if (!ctype_digit($params->id)) {
        $res->setStatusCode(404)->withText('Não encontrado');
        return;
    }
    $res->withJson(['id' => (int) $params->id]);
});
```

Parâmetro é entrada do usuário. Pode conter espaços, `<` ou `..`: nunca o coloque em um caminho de
arquivo ou no HTML sem conferir. Veja [Segurança](../guides/security.md).

## Grupos de rotas {#route-groups}

Compartilhe um prefixo e middleware:

```php
$app->group('/admin', function () use ($app) {
    $app->get('/usuarios', $listar);              // GET /admin/usuarios

    $app->group('/relatorios', function () use ($app) {
        $app->get('/vendas', $vendas);            // GET /admin/relatorios/vendas
    }, [$exigeContador]);
}, [$exigeAdmin]);
```

Grupos podem ser aninhados. `/admin/relatorios/vendas` executa `$exigeAdmin`, depois
`$exigeContador`, depois o handler. Um prefixo vazio (`''`) compartilha só o middleware.

## Redirecionamentos

```php
$app->redirect('/blog-antigo', '/blog');       // 302, temporário
$app->redirect('/legado', '/', true);          // 301, permanente
```

Use 301 só quando a mudança for definitiva: o navegador memoriza. Os redirecionamentos são
conferidos antes das rotas e **não** passam por middleware. Para redirecionar com uma regra, como
exigir login, chame `$res->redirect()` em um handler.

## Caminhos desconhecidos {#unknown-paths}

```php
$app->set404Handler(function ($req, $res) {
    $res->setStatusCode(404)->withTemplate(__DIR__ . '/templates/404.php');
});
```

Um *fallback handler* substitui o de 404 e decide por conta própria, o que serve a uma aplicação
de página única:

```php
$app->setFallbackHandler(function ($req, $res) {
    $res->withHtml(file_get_contents(__DIR__ . '/public/app.html'));
});
```

!!! warning
    O middleware global roda antes do handler de 404, mas **não** antes de um fallback handler.

## Ordem e precedência

1. Redirecionamentos.
2. Rotas sem parâmetros. `/usuarios/novo` vence `/usuarios/[id]`, em qualquer ordem.
3. Rotas com parâmetros com o mesmo primeiro trecho, na ordem de registro.
4. Rotas cujo primeiro trecho é um parâmetro.

Registrar de novo o mesmo método e caminho substitui o handler anterior.

## Veja também

[Middleware](middleware.md) · [Requisições](requests.md) · [Referência do Router](../reference/Router.md)
