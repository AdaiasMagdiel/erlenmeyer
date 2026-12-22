# Templates

Erlenmeyer uses PHP files as templates. There is no new syntax to learn.

```php
$app->get('/users/[id]', function ($req, $res, $params) {
    $res->withTemplate(__DIR__ . '/templates/user.php', ['name' => 'Ada']);
});
```

`templates/user.php`:

```html+php
<h1><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h1>
```

Each key of the array becomes a variable. A missing file throws `RuntimeException`. If the
template throws, the half-rendered page is discarded.

## Escape everything

PHP does not escape for you. A short helper keeps templates readable:

```php
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
```

`e()` protects HTML text and quoted attributes. It is **not** enough inside `<script>`, where you
should use `json_encode($value, JSON_HEX_TAG)`, or for a URL in `href`, where you must also check
that it starts with `https://` or `/`.

## Layouts

`withTemplate()` has no inheritance. Render the page, then pass it to the layout:

```php
--8<-- "examples/notes/src/helpers.php"
```

The [tutorial](../tutorial/templates.md) shows this in use.

## Partials

A template can include another, which sees the same variables:

```php
<?php require __DIR__ . '/partials/menu.php' ?>
```

## Using Twig instead

For automatic escaping and inheritance, install it with `composer require twig/twig` and pass the
result to `withHtml()`:

```php
$twig = new \Twig\Environment(new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates'));

$app->get('/', function ($req, $res) use ($twig) {
    $res->withHtml($twig->render('home.twig', ['name' => 'Ada']));
});
```

## See also

[Responses](responses.md) · [Security](../guides/security.md)
