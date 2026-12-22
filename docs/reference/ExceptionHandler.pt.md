# ExceptionHandler

`AdaiasMagdiel\Erlenmeyer\Exception\Handler` associa tipos de exceção a funções. Registre por `App::setExceptionHandler()`.

!!! tip "Explicado com exemplos"
    [Tratamento de erros](../concepts/errors.md)

## Métodos

### `register(string $throwableClass, callable $handler): void`

Associa uma classe ou interface. Lança `InvalidArgumentException` se não for um `Throwable`.

### `getHandler(Throwable $e): ?Closure`

Procura a classe exata, depois as classes pai, depois interfaces e por fim `Throwable`.
