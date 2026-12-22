# 2. Banco de dados

O Erlenmeyer não tem camada de banco. Usamos o PDO, que vem com o PHP.

```sql
--8<-- "examples/notes/src/schema.sql"
```

```php
--8<-- "examples/notes/src/database.php"
```

- `ERRMODE_EXCEPTION` faz uma consulta com falha lançar exceção, que chega ao
  [tratador de erros](../concepts/errors.md) em vez de falhar em silêncio.
- O esquema roda em toda requisição porque só cria o que falta. Em um projeto maior, use uma
  ferramenta de migração.

**Sempre use prepared statements**, com `?` no lugar dos valores. Montar SQL juntando strings
deixa o visitante mudar a sua consulta (SQL injection).

Próximo: [Templates](templates.md).
