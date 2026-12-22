# 3. Templates

Templates são arquivos PHP. O [`withTemplate()`](../concepts/templates.md) transforma um array
nas variáveis que eles usam.

```php
--8<-- "examples/notes/src/helpers.php"
```

`e()` escapa um valor para HTML. O nome é curto porque você vai usá-la em todo valor impresso.
`view()` renderiza a página primeiro e depois a coloca dentro do layout, para nenhuma página
repetir o `<head>`.

`templates/layout.php`:

```html+php
--8<-- "examples/notes/templates/layout.php"
```

`$content` é o único valor impresso sem `e()`: é HTML que o template da página já produziu e
escapou.

**Alternativa:** se as páginas ficarem complexas, use o Twig. Ele escapa automaticamente, ao
custo de uma dependência e de uma segunda linguagem. Veja [Templates](../concepts/templates.md).

Próximo: [Contas](accounts.md).
