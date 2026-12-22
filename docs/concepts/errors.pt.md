# Tratamento de erros

Toda exceção não capturada em uma rota ou middleware chega a um tratador, então uma falha não
mostra uma página quebrada.

## O padrão

O visitante vê apenas:

```html
<h1>500 Internal Server Error</h1>
```

A exceção vai para o log de erros do PHP. Em desenvolvimento você pode mostrar a mensagem:

```php
$app->setDebug(getenv('APP_ENV') === 'development');
```

Nunca ligue isso em produção: mensagens costumam trazer consultas, caminhos ou credenciais.

## Seus tratadores

```php
$app->setExceptionHandler(Throwable::class, function ($req, $res, Throwable $e) {
    error_log((string) $e);                          // agora o log é por sua conta
    $res->setStatusCode(500)->withText('Algo deu errado');
});
```

Um tratador recebe a requisição, a resposta e a exceção. Defina o status, ou ele fica como estava.

## Exceções com significado

Crie suas classes para separar problemas esperados de bugs:

```php
class NaoEncontrado extends DomainException {}

$app->setExceptionHandler(NaoEncontrado::class, function ($req, $res, NaoEncontrado $e) {
    $res->withError(404, $e->getMessage());     // mensagem que você escreveu para o cliente
});

$app->get('/usuarios/[id]', function ($req, $res, $params) use ($usuarios) {
    $usuario = $usuarios->buscar($params->id) ?? throw new NaoEncontrado('Usuário não encontrado');
    $res->withJson($usuario);
});
```

Isso deixa os handlers curtos. Devolver o erro direto, com `$res->withError()`, é igualmente bom
quando só uma rota precisa.

## Qual tratador roda

1. A classe exata da exceção.
2. As classes pai, da mais próxima para a mais distante.
3. Uma interface que ela implementa, na ordem de registro.
4. `Throwable`.

## Warnings e notices do PHP

Sob o `run()`, warnings e notices viram `ErrorException`, então uma variável indefinida para a
requisição em vez de ser impressa na página. Erros silenciados com `@`, excluídos pelo
`error_reporting()` e deprecações ficam com o PHP.

Erros fatais, como falta de memória, pulam os seus tratadores e mostram um "Fatal Error" genérico.

## Depois que a saída começou

Se o erro acontecer depois que parte da resposta chegou ao cliente, o status não pode mais mudar.
O erro vai para o log.

## 404 não é exceção

Caminhos desconhecidos vão para o [handler de 404](routing.md#unknown-paths).

## Veja também

[Handlers personalizados](../advanced/custom-handlers.md) · [Segurança](../guides/security.md)
