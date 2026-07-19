<?php

declare(strict_types=1);

namespace Praxo\App\Contracts;

use Closure;

/**
 * Contract for the event dispatcher / hook system.
 *
 * Powers WordPress-style "actions" and "filters" as well as typed event
 * objects, allowing modules, plugins and themes to react to or modify
 * core behaviour without patching core code.
 */
interface EventDispatcherInterface
{
    /**
     * Register a listener for the given event name or class.
     */
    public function listen(string $event, Closure|array|string $listener, int $priority = 0): void;

    /**
     * Dispatch an event to all registered listeners.
     */
    public function dispatch(object|string $event, mixed $payload = null): mixed;

    /**
     * Determine if the given event has any registered listeners.
     */
    public function hasListeners(string $event): bool;

    /**
     * Remove all listeners for the given event.
     */
    public function forget(string $event): void;
}
