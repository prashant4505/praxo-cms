<?php

declare(strict_types=1);

namespace Praxo\App\Contracts;

use Closure;

/**
 * Contract for the application's dependency injection container.
 *
 * Implementations are responsible for binding abstractions to concrete
 * implementations and resolving them, enabling constructor injection
 * throughout core, modules, plugins and themes.
 */
interface ContainerInterface
{
    /**
     * Register a binding with the container.
     */
    public function bind(string $abstract, Closure|string|null $concrete = null, bool $shared = false): void;

    /**
     * Register a shared (singleton) binding with the container.
     */
    public function singleton(string $abstract, Closure|string|null $concrete = null): void;

    /**
     * Register an existing instance as shared in the container.
     */
    public function instance(string $abstract, object $instance): void;

    /**
     * Resolve the given abstract type from the container.
     */
    public function make(string $abstract, array $parameters = []): mixed;

    /**
     * Determine if the given abstract type has been bound.
     */
    public function has(string $abstract): bool;
}
