# ExceptionHandler

`AdaiasMagdiel\Erlenmeyer\Exception\Handler` maps exception types to functions. Register through `App::setExceptionHandler()`.

!!! tip "Explained with examples"
    [Error handling](../concepts/errors.md)

## Methods

### `register(string $throwableClass, callable $handler): void`

Associates a class or interface. Throws `InvalidArgumentException` if it is not a `Throwable`.

### `getHandler(Throwable $e): ?Closure`

Looks for the exact class, then parent classes, then interfaces, then `Throwable`.
