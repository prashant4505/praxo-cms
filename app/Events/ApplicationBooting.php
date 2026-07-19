<?php

declare(strict_types=1);

namespace Praxo\App\Events;

use Praxo\Core\Application;

/**
 * Dispatched once, right before service providers are booted.
 */
final class ApplicationBooting
{
    public function __construct(
        public readonly Application $app,
    ) {
    }
}
