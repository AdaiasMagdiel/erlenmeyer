# Templates

O Erlenmeyer usa arquivos PHP como templates. Não há sintaxe nova para aprender.

```php
$app->get('/usuarios/[id]', function ($req, $res, $params) {
    $res->withTemplate(__DIR__ . '/templates/usuario.php', ['nome' => 'Ada']);
});
```

`templates/usuario.php`:

```html+php
<h1><?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></h1>
```

Cada chave do array vira uma variável. Um arquivo inexistente lança `RuntimeException`. Se o
template lançar uma exceção, a página pela metade é descartada.

## Escape tudo {#escape-everything}

O PHP não escapa por você. Um ajudante curto deixa os templates legíveis:

```php
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
```

`e()` protege texto HTML e atributos entre aspas. **Não** basta dentro de `<script>`, onde você
deve usar `json_encode($valor, JSON_HEX_TAG)`, nem para uma URL em `href`, onde também precisa
conferir se começa com `https://` ou `/`.

## Layouts

`withTemplate()` não tem herança. Renderize a página e passe o resultado ao layout:

```php
--8<-- "examples/notes/src/helpers.php"
```

O [tutorial](../tutorial/templates.md) mostra isso em uso.

## Partials

Um template pode incluir outro, que enxerga as mesmas variáveis:

```html+php
<?php require __DIR__ . '/partials/menu.php' ?>
```

## Usando o Twig

Para escape automático e herança, instale com `composer require twig/twig` e passe o resultado ao
`withHtml()`:

```php
$twig = new \Twig\Environment(new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates'));

$app->get('/', function ($req, $res) use ($twig) {
    $res->withHtml($twig->render('home.twig', ['nome' => 'Ada']));
});
```

## Veja também

[Respostas](responses.md) · [Segurança](../guides/security.md)
