<?php

declare(strict_types=1);

namespace Praxo\App\Providers;

use Praxo\App\Contracts\ServiceProviderInterface;
use Praxo\Core\Application;

/**
 * Base class for all service providers.
 *
 * Core, modules, plugins and themes extend this to hook into the
 * application lifecycle in a consistent, predictable way.
 */
abstract class ServiceProvider implements ServiceProviderInterface
{
    public function __construct(
        protected readonly Application $app,
    ) {
    }

    public function register(): void
    {
        // Intentionally empty: override to bind services into the container.
    }

    public function boot(): void
    {
        // Intentionally empty: override to bootstrap services after registration.
    }
}
