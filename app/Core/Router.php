<?php

declare(strict_types=1);

namespace Praxo\Core;

use Closure;
use Praxo\App\Contracts\RouterInterface;
use Praxo\App\Http\Request;
use Praxo\App\Http\Response;

/**
 * Route registrar and dispatcher.
 *
 * Route collection is functional; matching against the request and
 * running the controller/middleware pipeline is intentionally deferred
 * until the Http Kernel is implemented. Modules, plugins and themes will
 * register routes through this same API regardless of where they live.
 */
class Router implements RouterInterface
{
    /** @var array<int, array{methods: array<int, string>, uri: string, action: Closure|array|string}> */
    protected array $routes = [];

    public function map(array $methods, string $uri, Closure|array|string $action): void
    {
        $this->routes[] = [
            'methods' => array_map(strtoupper(...), $methods),
            'uri' => $uri,
            'action' => $action,
        ];
    }

    public function get(string $uri, Closure|array|string $action): void
    {
        $this->map(['GET'], $uri, $action);
    }

    public function post(string $uri, Closure|array|string $action): void
    {
        $this->map(['POST'], $uri, $action);
    }

    /**
     * @return array<int, array{methods: array<int, string>, uri: string, action: Closure|array|string}>
     */
    public function routes(): array
    {
        return $this->routes;
    }

    public function dispatch(Request $request): Response
    {
        return new Response(content: 'Not implemented: route matching is not built yet.', status: 501);
    }
}
