<?php

declare(strict_types=1);

namespace Praxo\App\Contracts;

use Closure;
use Praxo\App\Http\Request;
use Praxo\App\Http\Response;

/**
 * Contract for the HTTP router.
 *
 * Route registration is intentionally minimal at this stage; matching
 * and dispatch logic will be implemented once the Http Kernel pipeline
 * (middleware, controllers, REST/GraphQL endpoints) is built out.
 */
interface RouterInterface
{
    /**
     * Register a route for one or more HTTP verbs.
     */
    public function map(array $methods, string $uri, Closure|array|string $action): void;

    /**
     * Resolve the current request to a response.
     */
    public function dispatch(Request $request): Response;
}
