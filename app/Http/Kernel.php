<?php

declare(strict_types=1);

namespace Praxo\App\Http;

use Praxo\Core\Application;

/**
 * The Http Kernel receives an incoming Request and turns it into a
 * Response, running it through the global middleware stack and the
 * Router.
 *
 * Routing and middleware pipeline execution are intentionally left
 * unimplemented until the Router is built; this class only establishes
 * the seam so the rest of the application can depend on it.
 */
final class Kernel
{
    /**
     * Global middleware, run on every request, in order.
     *
     * @var array<class-string<\Praxo\App\Contracts\MiddlewareInterface>>
     */
    protected array $middleware = [];

    public function __construct(
        private readonly Application $app,
    ) {
    }

    /**
     * Handle an incoming request and produce a response.
     */
    public function handle(Request $request): Response
    {
        return new Response(
            content: 'Not implemented: routing is not wired up yet.',
            status: 501,
        );
    }
}
