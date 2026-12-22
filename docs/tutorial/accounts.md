# 4. Accounts

## Protecting forms first

Any website can make your visitor's browser submit a form to your site, and the browser sends
their cookies with it. To tell your own forms apart, put a secret token in each one and check it.
This is CSRF protection, and Erlenmeyer leaves it to you:

```php
--8<-- "examples/notes/src/security.php"
```

Both are [middleware](../concepts/middleware.md). `csrfProtection()` is global, so a new form
cannot be left unprotected by accident. `loginRequired()` is applied only where it is needed.

## Register, sign in, sign out

```php
--8<-- "examples/notes/src/auth.php"
```

Choices worth noticing:

- `password_hash()` and `password_verify()` store passwords safely. Never store the password itself.
- The same message answers a wrong e-mail and a wrong password, so nobody can discover which
  accounts exist by signing in. The registration form does reveal it; if that matters to you,
  confirm accounts by e-mail instead.
- `Session::regenerate()` gives the visitor a new session ID after signing in.
- Signing out is a `POST`. With a `GET` link, any page could sign your users out.
- After a successful `POST` we redirect, so reloading the page does not submit the form again.

`templates/auth/register.php`:

```html+php
--8<-- "examples/notes/templates/auth/register.php"
```

`templates/auth/login.php` is the same with a different action.

Next: [Notes](notes.md).
