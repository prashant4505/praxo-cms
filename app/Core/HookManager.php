<?php

declare(strict_types=1);

namespace Praxo\Core;

use Closure;
use Praxo\App\Contracts\EventDispatcherInterface;

/**
 * Familiar "actions" and "filters" API layered on top of the
 * EventDispatcher, giving plugin authors a lightweight, WordPress-style
 * hook vocabulary without introducing a second event system.
 *
 * - An "action" is a hook whose listeners are notified but whose return
 *   value is ignored (side effects only).
 * - A "filter" is a hook whose listeners receive and return a value,
 *   allowing it to be progressively transformed by each listener.
 */
class HookManager
{
    public function __construct(
        protected readonly EventDispatcherInterface $events,
    ) {
    }

    /**
     * Register a callback to run on a named action.
     */
    public function addAction(string $hook, Closure|array|string $callback, int $priority = 10): void
    {
        $this->events->listen("action:{$hook}", $callback, $priority);
    }

    /**
     * Trigger all callbacks registered for a named action.
     */
    public function doAction(string $hook, mixed $payload = null): void
    {
        $this->events->dispatch("action:{$hook}", $payload);
    }

    /**
     * Register a callback to transform a named filter's value.
     */
    public function addFilter(string $hook, Closure|array|string $callback, int $priority = 10): void
    {
        $this->events->listen("filter:{$hook}", $callback, $priority);
    }

    /**
     * Pass a value through all callbacks registered for a named filter.
     */
    public function applyFilters(string $hook, mixed $value): mixed
    {
        return $this->events->dispatch("filter:{$hook}", $value);
    }
}
