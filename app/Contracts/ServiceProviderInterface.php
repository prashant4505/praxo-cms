<?php

declare(strict_types=1);

namespace Praxo\App\Contracts;

/**
 * Contract for service providers, the primary extension point used by
 * core, modules, plugins and themes to bind services into the container
 * and bootstrap functionality once the container is fully assembled.
 */
interface ServiceProviderInterface
{
    /**
     * Register bindings into the container.
     *
     * Register only — must not resolve other services here, since other
     * providers may not have registered their bindings yet.
     */
    public function register(): void;

    /**
     * Bootstrap any application services after all providers are registered.
     */
    public function boot(): void;
}
