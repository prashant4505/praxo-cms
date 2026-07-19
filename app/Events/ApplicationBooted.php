<?php

declare(strict_types=1);

namespace Praxo\App\Events;

use Praxo\Core\Application;

/**
 * Dispatched once, right after all service providers and active plugins
 * have been booted. Safe point for listeners that need the application
 * fully assembled.
 */
final class ApplicationBooted
{
    public function __construct(
        public readonly Application $app,
    ) {
    }
}
