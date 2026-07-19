<?php

declare(strict_types=1);

namespace Praxo\App\Exceptions;

use Throwable;

/**
 * Central exception handler.
 *
 * Reporting (logging, error tracking integrations) and rendering
 * (HTML error pages vs. JSON problem-details for the API/GraphQL
 * layer) are left unimplemented until the logging and HTTP layers
 * exist.
 */
class Handler
{
    public function report(Throwable $exception): void
    {
    }

    public function render(Throwable $exception): void
    {
    }
}
