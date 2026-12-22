# Respostas

`Response` junta o status, os headers, os cookies e o corpo. Nada chega ao cliente até ela ser
enviada, o que o `run()` faz depois que o handler termina.

## Corpo

```php
$res->withText('Texto puro');
$res->withHtml('<h1>HTML</h1>');
$res->withJson(['id' => 1]);                                     // formatado
$res->withJson(['id' => 1], JSON_UNESCAPED_UNICODE);             // suas flags
$res->withTemplate(__DIR__ . '/templates/home.php', ['n' => 1]);
```

Cada um define o `Content-Type` correspondente. Para páginas, veja [Templates](templates.md).
`withHtml()` imprime exatamente o que você passar, então escape os dados do usuário.

Cada chamada **substitui** o corpo. Para montar em partes, junte a string antes.

## Status e headers

```php
$res->setStatusCode(201)
    ->setHeader('Location', '/usuarios/7')
    ->withJson(['id' => 7]);

$res->removeHeader('X-Debug');
```

Os nomes dos headers são guardados como você escreve, então use a mesma capitalização ao
substituir um.

## Redirecionamentos

```php
$res->redirect('/login');        // 302
$res->redirect('/nova-url', 301); // permanente
```

`redirect()` não interrompe o seu código: faça `return` depois.

Depois de um `POST` de formulário bem-sucedido, redirecione. Senão, recarregar a página envia de
novo.

!!! warning "Redirecionamento aberto"
    Não redirecione para uma URL vinda da requisição, como `?next=`, sem conferir. Aceite apenas
    caminhos locais:

    ```php
    $next = $req->getQueryParam('next', '/');
    if (!is_string($next) || !preg_match('#^/(?![/\\\\])#', $next)) {
        $next = '/';
    }
    $res->redirect($next);
    ```

## Erros

```php
$res->withError(404, 'Usuário não encontrado');   // {"error": "..."}
$res->withError(403, 'Proibido', false);          // texto puro
```

## Cookies

```php
$res->withCookie('tema', 'escuro', time() + 86400 * 30, secure: true, httpOnly: false);
$res->withCookie('tema', '', 1);                  // apagar: uma data no passado
```

Os argumentos são `name, value, expire, path, domain, secure, httpOnly, sameSite`. Leia cookies em
`$_COOKIE`.

`sameSite` controla se o cookie acompanha requisições iniciadas por outros sites:

```php
$res->withCookie('prefs', 'compacto', secure: true, sameSite: 'Lax');
```

`'Strict'` nunca envia, `'Lax'` envia quando o visitante segue um link, e `'None'` sempre envia e
exige `secure`. Para o cookie de sessão, veja [Sessões](sessions.md#cookie-settings).

## Arquivos

```php
$res->withFile(__DIR__ . '/../storage/nota.pdf');   // baixa como anexo
$res->removeHeader('Content-Disposition');          // ou exibe no navegador
```

O arquivo inteiro é lido para a memória; deixe o servidor web entregar arquivos grandes ou
públicos. Nunca monte o caminho com entrada do usuário sem conferir, ou o visitante baixa qualquer
arquivo: veja [Segurança](../guides/security.md#files-and-paths).

## CORS

```php
$res->setCORS([
    'origin' => ['https://app.exemplo.com'],
    'methods' => ['GET', 'POST'],
    'headers' => ['Content-Type', 'Authorization'],
], $req->getHeader('Origin'));
```

A configuração completa, com preflight, está em
[CORS e autenticação](../guides/handling-cors-and-auth.md).

## Enviando antes e streaming

```php
$res->withText('ok')->send();
```

`send()` funciona uma vez; chamar de novo lança exceção. Para saídas grandes demais para a
memória, faça `echo` e `flush()` você mesmo, definindo os headers com `header()` **antes** do
primeiro byte. Inicie a sessão antes disso também.

## Veja também

[Requisições](requests.md) · [Referência do Response](../reference/Response.md)
