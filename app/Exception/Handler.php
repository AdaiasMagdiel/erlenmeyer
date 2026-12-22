<?php

namespace AdaiasMagdiel\Erlenmeyer\Exception;

use Closure;
use InvalidArgumentException;
use Throwable;

class Handler
{
    private array $handlers = [];

    public function register(string $throwableClass, callable $handler): void
    {
        if (!is_a($throwableClass, Throwable::class, true)) {
            throw new InvalidArgumentException("Invalid throwable class: $throwableClass");
        }
        $this->handlers[$throwableClass] = Closure::fromCallable($handler);
    }

    public function getHandler(Throwable $e): ?Closure
    {
        // The class itself first, then its parents.
        for ($class = get_class($e); $class; $class = get_parent_class($class)) {
            if (isset($this->handlers[$class])) {
                return $this->handlers[$class];
            }
        }

        // Then interfaces, in registration order, leaving Throwable as the last resort.
        foreach ($this->handlers as $type => $handler) {
            if ($type !== Throwable::class && interface_exists($type) && $e instanceof $type) {
                return $handler;
            }
        }

        return $this->handlers[Throwable::class] ?? null;
    }
}
