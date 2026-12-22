# 4. Contas

## Primeiro, proteger os formulários

Qualquer site pode fazer o navegador do seu visitante enviar um formulário para o seu, e o
navegador manda os cookies junto. Para reconhecer os seus próprios formulários, coloque um token
secreto em cada um e confira. Isso é a proteção contra CSRF, e o Erlenmeyer deixa com você:

```php
--8<-- "examples/notes/src/security.php"
```

Os dois são [middleware](../concepts/middleware.md). `csrfProtection()` é global, então um
formulário novo não fica desprotegido por esquecimento. `loginRequired()` é aplicado só onde é
necessário.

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
- Sair é um `POST`. Com um link `GET`, qualquer página poderia deslogar seus usuários.
- Depois de um `POST` bem-sucedido redirecionamos, para recarregar a página não reenviar o
  formulário.

`templates/auth/register.php`:

```html+php
--8<-- "examples/notes/templates/auth/register.php"
```

`templates/auth/login.php` é igual, com outra `action`.

Próximo: [Notas](notes.md).
