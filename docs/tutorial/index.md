# Tutorial

You will build **Notes**: visitors create an account, sign in, and write notes only they can see.
It is small, but it has what most applications have: a database, forms, authentication,
protection against common attacks, and tests.

The finished code is in [`examples/notes`](https://github.com/AdaiasMagdiel/erlenmeyer/tree/main/examples/notes).
The listings on these pages are read from those files, and the project's test suite runs the
application, so what you read is what runs.

1. [Project layout](layout.md)
2. [Database](database.md)
3. [Templates](templates.md)
4. [Accounts](accounts.md)
5. [Notes](notes.md)
6. [Tests and next steps](tests.md)

You need PHP 8.2+ with the `pdo_sqlite` extension, and basic knowledge of PHP, HTML and SQL.

## Run the finished version

```bash
git clone https://github.com/AdaiasMagdiel/erlenmeyer.git
cd erlenmeyer
composer install
php -S localhost:8000 -t examples/notes/public examples/notes/public/index.php
```
