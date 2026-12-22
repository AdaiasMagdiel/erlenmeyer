# Session

`AdaiasMagdiel\Erlenmeyer\Session` só tem métodos estáticos. Cada um inicia a sessão se preciso, menos o `close()`.

!!! tip "Explicado com exemplos"
    [Sessões](../concepts/sessions.md) · [Segurança](../guides/security.md)

## Valores

### `get(string $key, $default = null)`

O valor, ou o padrão.

### `set(string $key, $value): void`

Grava um valor. Lança `InvalidArgumentException` para chave vazia ou numérica.

### `has(string $key): bool`

Se a chave existe e não é `null`.

### `remove(string $key): void`

Remove uma chave.

## Mensagens flash

### `flash(string $key, $value): void`

Guarda um valor até ser lido uma vez. Lança `InvalidArgumentException` para chave vazia.

### `getFlash(string $key, $default = null)`

Devolve e remove.

### `hasFlash(string $key): bool`

Confere sem remover.

## Ciclo de vida

### `regenerate(bool $deleteOldSession = true): void`

Troca o ID da sessão. Chame depois de entrar ou sair.

### `destroy(): void`

Apaga todos os dados da sessão e troca o ID. Chame antes de qualquer saída.

### `close(): void`

Grava e libera a trava.
