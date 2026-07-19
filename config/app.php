<?php

declare(strict_types=1);

/**
 * Core application configuration.
 */
return [

    // Human-readable name, shown in admin UI and default page titles.
    'name' => env('APP_NAME', 'Praxo CMS'),

    // "local", "staging", "production", etc.
    'env' => env('APP_ENV', 'local'),

    // Enables verbose error output. Always false in production.
    'debug' => (bool) env('APP_DEBUG', true),

    // Base URL the application is served from.
    'url' => env('APP_URL', 'http://localhost'),

    // Default timezone for date/time functions.
    'timezone' => env('APP_TIMEZONE', 'UTC'),

    // Default locale for translations, formatting, etc.
    'locale' => env('APP_LOCALE', 'en'),

    // Fallback locale when a translation is missing for the active locale.
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    // Key used for encryption/signing. Generate and set a strong value
    // via the environment before deploying.
    'key' => env('APP_KEY'),

    /*
     * Application service providers booted on every request. Providers
     * contributed by modules, plugins and themes are registered
     * separately by their respective managers.
     */
    'providers' => [
        \Praxo\App\Providers\AppServiceProvider::class,
    ],

    // Enables the (future) headless mode, exposing content over REST/GraphQL
    // without requiring a themed front end.
    'headless' => (bool) env('APP_HEADLESS', false),

];
