# 5. Notes

```php
--8<-- "examples/notes/src/notes.php"
```

## One group, one rule

[`group()`](../concepts/routing.md#route-groups) applies `loginRequired()` to every route inside
it. The empty prefix means the paths do not change.

## Check ownership, not only sign-in

Being signed in does not mean the note is yours: anyone can type `/notes/7/edit`. Every query
includes `user_id`. Answering "not found" instead of "forbidden" does not reveal that the note
exists.

## PUT and DELETE from HTML forms

Forms only send `GET` and `POST`. A hidden `_method` field makes Erlenmeyer treat a `POST` as
`PUT`, `PATCH` or `DELETE`:

```html+php
--8<-- "examples/notes/templates/notes/index.php"
```

**Alternative:** `POST /notes/[id]/delete` also works and needs no hidden field. Using the methods
keeps the same URLs usable by a [JSON API](../guides/building-an-api.md).

Next: [Tests and next steps](tests.md).
