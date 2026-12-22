# 3. Templates

Templates are PHP files. [`withTemplate()`](../concepts/templates.md) turns an array into the
variables they use.

```php
--8<-- "examples/notes/src/helpers.php"
```

`e()` escapes a value for HTML. It has a short name because you will use it on every value you
print. `view()` renders the page first and then places it inside the layout, so each page does not
repeat the `<head>`.

`templates/layout.php`:

```html+php
--8<-- "examples/notes/templates/layout.php"
```

`$content` is the only value printed without `e()`: it is HTML that the page template already
produced and escaped.

**Alternative:** if your pages grow complex, use Twig. It escapes automatically, at the cost of a
dependency and a second language. See [Templates](../concepts/templates.md).

Next: [Accounts](accounts.md).
