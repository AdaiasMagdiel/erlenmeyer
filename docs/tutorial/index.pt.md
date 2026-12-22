# Tutorial

Você vai construir o **Notas**: o visitante cria uma conta, entra e escreve notas que só ele vê.
É pequeno, mas tem o que quase toda aplicação tem: banco de dados, formulários, autenticação,
proteção contra ataques comuns e testes.

O código pronto está em [`examples/notes`](https://github.com/AdaiasMagdiel/erlenmeyer/tree/main/examples/notes).
Os trechos destas páginas são lidos desses arquivos, e a suíte de testes do projeto executa a
aplicação, então o que você lê é o que roda. O código usa nomes em inglês.

1. [Estrutura do projeto](layout.md)
2. [Banco de dados](database.md)
3. [Templates](templates.md)
4. [Contas](accounts.md)
5. [Notas](notes.md)
6. [Testes e próximos passos](tests.md)

Você precisa de PHP 8.2+ com a extensão `pdo_sqlite`, e do básico de PHP, HTML e SQL.

## Rodando a versão pronta

```bash
git clone https://github.com/AdaiasMagdiel/erlenmeyer.git
cd erlenmeyer
composer install
php -S localhost:8000 -t examples/notes/public examples/notes/public/index.php
```
