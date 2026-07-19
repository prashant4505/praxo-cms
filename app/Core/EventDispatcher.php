<?php

declare(strict_types=1);

namespace Praxo\Core;

use Closure;
use Praxo\App\Contracts\EventDispatcherInterface;

/**
 * Priority-ordered event dispatcher.
 *
 * Serves as both a typed event bus (dispatching event objects to
 * listeners) and a WordPress-style hook system (named actions/filters),
 * so modules, plugins and themes have a single, consistent extension
 * mechanism.
 */
class EventDispatcher implements EventDispatcherInterface
{
    /** @var array<string, array<int, array<int, Closure|array|string>>> */
    protected array $listeners = [];

    public function listen(string $event, Closure|array|string $listener, int $priority = 0): void
    {
        $this->listeners[$event][$priority][] = $listener;
    }

    public function dispatch(object|string $event, mixed $payload = null): mixed
    {
        $name = is_object($event) ? $event::class : $event;

        if (! $this->hasListeners($name)) {
            return $payload;
        }

        krsort($this->listeners[$name]);

        $result = $payload ?? $event;

        foreach ($this->listeners[$name] as $listenersAtPriority) {
            foreach ($listenersAtPriority as $listener) {
                $result = $this->call($listener, is_object($event) ? $event : $result) ?? $result;
            }
        }

        return $result;
    }

    public function hasListeners(string $event): bool
    {
        return ! empty($this->listeners[$event]);
    }

    public function forget(string $event): void
    {
        unset($this->listeners[$event]);
    }

    protected function call(Closure|array|string $listener, mixed $payload): mixed
    {
        if (is_string($listener) && function_exists($listener)) {
            return $listener($payload);
        }

        if (is_string($listener) && class_exists($listener)) {
            $listener = [new $listener(), 'handle'];
        }

        return $listener($payload);
    }
}
