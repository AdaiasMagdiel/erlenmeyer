# 5. Notas

```php
--8<-- "examples/notes/src/notes.php"
```

## Um grupo, uma regra

O [`group()`](../concepts/routing.md#route-groups) aplica `loginRequired()` a todas as rotas de
dentro. O prefixo vazio mantém os caminhos como estão.

## Confira o dono, não só o login {#check-ownership-not-only-sign-in}

Estar logado não significa que a nota é sua: qualquer um pode digitar `/notes/7/edit`. Toda
consulta inclui `user_id`. Responder "não encontrada" em vez de "proibido" não revela que a nota
existe.

## PUT e DELETE em formulários HTML

Formulários só enviam `GET` e `POST`. Um campo oculto `_method` faz o Erlenmeyer tratar um `POST`
como `PUT`, `PATCH` ou `DELETE`:

```html+php
--8<-- "examples/notes/templates/notes/index.php"
```

**Alternativa:** `POST /notes/[id]/delete` também funciona e dispensa o campo oculto. Usar os
métodos permite que as mesmas URLs sirvam a uma [API JSON](../guides/building-an-api.md).

Próximo: [Testes e próximos passos](tests.md).
