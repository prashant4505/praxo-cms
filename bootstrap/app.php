<?php

declare(strict_types=1);

use Praxo\Core\Application;

/**
 * Create and configure the Application instance.
 *
 * This file is the single source of truth for building the application
 * and is shared by the public web entry point, the future CLI console,
 * and the test suite.
 */

$app = new Application(basePath: dirname(__DIR__));

foreach ($app->make(\Praxo\Core\Config::class)->get('app.providers', []) as $provider) {
    $app->register($provider);
}

return $app;
