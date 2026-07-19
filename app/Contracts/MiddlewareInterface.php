<?php

declare(strict_types=1);

namespace Praxo\App\Contracts;

use Closure;
use Praxo\App\Http\Request;
use Praxo\App\Http\Response;

/**
 * Contract for HTTP middleware.
 *
 * Middleware form the request/response pipeline that the future Router
 * and Http Kernel will run before/after dispatching to a controller,
 * enabling cross-cutting concerns (auth, CORS, throttling, i18n, etc.).
 */
interface MiddlewareInterface
{
    /**
     * Handle an incoming request and pass it to the next stage in the pipeline.
     */
    public function handle(Request $request, Closure $next): Response;
}
