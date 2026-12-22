# Session

`AdaiasMagdiel\Erlenmeyer\Session` has only static methods. Each one starts the session if needed, except `close()`.

!!! tip "Explained with examples"
    [Sessions](../concepts/sessions.md) · [Security](../guides/security.md)

## Values

### `get(string $key, $default = null)`

The value, or the default.

### `set(string $key, $value): void`

Stores a value. Throws `InvalidArgumentException` for an empty or numeric key.

### `has(string $key): bool`

Whether the key exists and is not `null`.

### `remove(string $key): void`

Removes a key.

## Flash messages

### `flash(string $key, $value): void`

Keeps a value until it is read once. Throws `InvalidArgumentException` for an empty key.

### `getFlash(string $key, $default = null)`

Returns and removes it.

### `hasFlash(string $key): bool`

Checks without removing.

## Lifecycle

### `regenerate(bool $deleteOldSession = true): void`

Replaces the session ID. Call after signing in or out.

### `destroy(): void`

Erases all session data and changes the ID. Call it before any output.

### `close(): void`

Saves and releases the lock.
