<?php

declare(strict_types=1);

namespace Praxo\App\Providers;

/**
 * Default application service provider.
 *
 * Registered by `bootstrap/app.php` on every request. Add project-wide
 * bindings and bootstrapping here, or register additional providers
 * from `config/app.php`.
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
    }
}
