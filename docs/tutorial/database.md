# 2. Database

Erlenmeyer has no database layer. We use PDO, which comes with PHP.

```sql
--8<-- "examples/notes/src/schema.sql"
```

```php
--8<-- "examples/notes/src/database.php"
```

- `ERRMODE_EXCEPTION` makes a failed query throw, so it reaches the
  [error handler](../concepts/errors.md) instead of failing in silence.
- The schema runs on every request because it only creates what is missing. In a larger project,
  use a migration tool instead.

**Always use prepared statements**, with `?` placeholders. Building SQL by joining strings lets a
visitor change your query (SQL injection).

Next: [Templates](templates.md).
