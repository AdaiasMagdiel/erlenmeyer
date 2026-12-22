# Requisições

`Request` é o que o cliente enviou. É o primeiro argumento de todo handler e middleware.

!!! danger "A entrada não é sanitizada"
    Valores de query, formulário, JSON, headers e rota chegam exatamente como o cliente mandou.
    Escape ao imprimir, use prepared statements no SQL e valide antes de qualquer outra coisa.

## Método e caminho

```php
$req->getMethod();   // "GET"
$req->getUri();      // "/busca" (sem query string, ainda codificado)
```

## Query string e formulários

```php
$pagina = (int) $req->getQueryParam('pagina', 1);    // /posts?pagina=2
$email = $req->getFormDataParam('email', '');        // campo POST

$req->getQueryParams();                              // todos, como array
$req->getFormData();
```

Um valor pode ser um **array**: `?tag[]=a&tag[]=b`. O visitante pode fazer isso em qualquer
campo, então confira antes de usar funções de string:

```php
$email = $req->getFormDataParam('email', '');
if (!is_string($email)) {
    $email = '';
}
```

Os dados de formulário são o que o PHP coloca em `$_POST`, preenchido só em requisições `POST`.
Um formulário com `_method` continua sendo um `POST` por baixo e funciona. Um `PUT` de verdade,
vindo de um cliente de API, manda os dados no corpo: leia com `getJson()` ou `getRawBody()`.

## JSON

`getJson()` **lança exceção** se o `Content-Type` não for `application/json` (ou um tipo terminado
em `+json`) ou se o corpo for inválido. Uma exceção não tratada é um 500, então transforme em 400:

```php
try {
    $dados = $req->getJson();
} catch (RuntimeException $e) {
    $res->withError(400, 'Envie um corpo JSON válido');
    return;
}

if (!is_array($dados) || !is_string($dados['nome'] ?? null)) {
    $res->withError(422, 'O campo "nome" é obrigatório');
    return;
}
```

`getJson(assoc: false)` devolve objetos. `getJson(ignoreContentType: true)` pula a conferência do
header e devolve `null` para JSON inválido, útil em webhooks que mandam o tipo errado.

## Corpo bruto

```php
$payload = $req->getRawBody();   // necessário para conferir assinaturas de webhook
```

## Headers e cookies

```php
$req->getHeader('Authorization');   // ignora maiúsculas, null se ausente
$req->hasHeader('X-Requested-With');
$req->getHeaders();                 // nomes em minúsculas

$tema = $_COOKIE['tema'] ?? 'claro';   // cookies vêm direto do PHP
```

## Arquivos

```php
$foto = $req->getFile('foto');           // name, type, tmp_name, error, size
$segunda = $req->getFile('fotos', 1);    // de <input name="fotos[]" multiple>
```

Tratar um upload com segurança pede cuidado: siga [Upload de arquivos](../guides/file-uploads.md).

## Informações do cliente

```php
$req->getIp();
$req->getUserAgent();
$req->isAjax();     // X-Requested-With: XMLHttpRequest, que o cliente pode não mandar
$req->isSecure();   // HTTPS
```

### Atrás de um proxy {#behind-a-proxy}

Por padrão `getIp()` é o `REMOTE_ADDR`, quem abriu a conexão. O header `X-Forwarded-For` é
ignorado, porque qualquer um pode enviá-lo. Atrás de um proxy ou balanceador, informe qual é:

```php
$app->setTrustedProxies(['10.0.0.1']);
```

Aí `getIp()` lê o `X-Forwarded-For` da direita para a esquerda, pulando os seus proxies, e devolve
o primeiro endereço que não é um deles. Liste todos os proxies da cadeia. Veja
[Deploy](../guides/deployment.md#behind-a-reverse-proxy-trusted-ips-and-https-detection).

## Veja também

[Respostas](responses.md) · [Referência do Request](../reference/Request.md)
