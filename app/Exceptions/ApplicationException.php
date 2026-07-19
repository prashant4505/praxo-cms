<?php

declare(strict_types=1);

namespace Praxo\App\Exceptions;

use RuntimeException;

/**
 * Base exception for all Praxo CMS core exceptions.
 *
 * Modules, plugins and themes are encouraged to extend this (or a more
 * specific subclass) rather than throwing generic exceptions, so the
 * future exception handler can render/report them consistently.
 */
class ApplicationException extends RuntimeException
{
}
