# Handlers personalizados

Receitas sobre o [Tratamento de erros](../concepts/errors.md).

## HTML para páginas, JSON para a API

Um tratador pode responder a cada cliente no seu formato:

```php
$app->setExceptionHandler(Throwable::class, function ($req, $res, Throwable $e) {
    error_log((string) $e);
    $res->setStatusCode(500);

    if (str_starts_with($req->getUri(), '/api/')) {
        $res->withJson(['error' => 'Erro interno']);
        return;
    }

    $res->withTemplate(__DIR__ . '/templates/500.php');
});
```

O handler de 404 pode usar o mesmo teste.

## Enviando erros a um serviço de monitoramento

Reporte e depois responda. Uma falha ao reportar não pode substituir a resposta:

```php
$app->setExceptionHandler(Throwable::class, function ($req, $res, Throwable $e) use ($monitor) {
    try {
        $monitor->capture($e, ['caminho' => $req->getUri()]);
    } catch (Throwable $falha) {
        error_log((string) $falha);
    }

    error_log((string) $e);
    $res->setStatusCode(500)->withText('Algo deu errado');
});
```

Não grave no log senhas, tokens ou corpos de requisição inteiros.

## Uma interface para erros esperados

```php
interface ErroHttp extends Throwable
{
    public function status(): int;
}

final class Conflito extends RuntimeException implements ErroHttp
{
    public function status(): int
    {
        return 409;
    }
}

$app->setExceptionHandler(ErroHttp::class, function ($req, $res, ErroHttp $e) {
    $res->withError($e->status(), $e->getMessage());   // mensagem escrita para o cliente
});
```

## Veja também

[Tratamento de erros](../concepts/errors.md) · [Referência do ExceptionHandler](../reference/ExceptionHandler.md)
