# 4. Contas

## Primeiro, proteger os formulários

Qualquer site pode fazer o navegador do seu visitante enviar um formulário para o seu, e o
navegador manda os cookies junto. Para reconhecer os seus próprios formulários, coloque um token
secreto em cada um e confira. Isso é a proteção contra CSRF. O Erlenmeyer a traz na classe `Csrf`, que você liga com uma linha
no `app.php`:

```php
$app->addMiddleware(Csrf::middleware());
```

Ela é global, então um formulário novo não fica desprotegido por esquecimento: um `POST` sem o
token recebe 403. Cada formulário inclui `Csrf::field()`.

O outro [middleware](../concepts/middleware.md), `loginRequired()`, é nosso e aplicado só onde é
necessário:

```php
--8<-- "examples/notes/src/security.php"
```

## Cadastrar, entrar e sair

```php
--8<-- "examples/notes/src/auth.php"
```

Escolhas que vale notar:

- `password_hash()` e `password_verify()` guardam senhas com segurança. Nunca grave a senha.
- E-mail errado e senha errada recebem a mesma mensagem, para ninguém descobrir quais contas
  existem tentando entrar. O formulário de cadastro revela isso; se for um problema, confirme as
  contas por e-mail.
- `Session::regenerate()` dá um novo ID de sessão ao visitante depois do login.
- `Session::destroy()` apaga tudo na saída.
- Sair é um `POST`. Com um link `GET`, qualquer página poderia deslogar seus usuários.
- Depois de um `POST` bem-sucedido redirecionamos, para recarregar a página não reenviar o
  formulário.

`templates/auth/register.php`:

```html+php
--8<-- "examples/notes/templates/auth/register.php"
```

`templates/auth/login.php` é igual, com outra `action`.

Próximo: [Notas](notes.md).
