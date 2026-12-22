# 1. Estrutura do projeto

```text
notes/
├── public/            única pasta que o servidor web expõe
│   ├── index.php      ponto de entrada
│   └── style.css
├── src/
│   ├── app.php        monta a aplicação
│   ├── database.php
│   ├── schema.sql
│   ├── helpers.php
│   ├── security.php   middleware
│   ├── auth.php       rotas de contas
│   └── notes.php      rotas de notas
├── templates/
└── data/              o arquivo SQLite, nunca exposto
```

O Erlenmeyer não exige estrutura nenhuma. Esta tem um motivo: só `public/` é acessível pelo
navegador, então código, templates e banco não podem ser baixados.

!!! note "No seu próprio projeto"
    Instale com `composer require adaiasmagdiel/erlenmeyer` e troque o `require` do
    `vendor/autoload.php` abaixo por `__DIR__ . '/../vendor/autoload.php'`. A versão do
    repositório aponta mais acima porque usa o `vendor` do próprio framework.

## O ponto de entrada

```php
--8<-- "examples/notes/public/index.php"
```

`session_set_cookie_params()` roda antes de qualquer sessão começar. `httponly` impede o
JavaScript de ler o cookie de sessão, e `samesite` evita que a maioria dos envios de formulário
vindos de outros sites o carreguem. Acrescente `'secure' => true` quando o site usar HTTPS.

## A fábrica da aplicação {#the-application-factory}

```php
--8<-- "examples/notes/src/app.php"
```

Em vez de criar o `$app` globalmente, este arquivo devolve uma função que o monta. O servidor web
passa um arquivo de banco real; os testes passam `:memory:`, um banco vazio para cada teste.

**Alternativa:** um único `index.php` com todas as rotas resolve quando são poucas. Divida quando
começar a rolar a tela para achar as coisas.

Próximo: [Banco de dados](database.md).
