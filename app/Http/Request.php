<?php

declare(strict_types=1);

namespace Praxo\App\Http;

/**
 * Represents an incoming HTTP request.
 *
 * This is a minimal, immutable data holder for now. Superglobal capture
 * (`fromGlobals()`), query/body parsing, file uploads and header
 * negotiation will be built out alongside the Router and Http Kernel.
 */
final class Request
{
    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed> $request
     * @param array<string, mixed> $server
     * @param array<string, string> $headers
     */
    public function __construct(
        public readonly string $method = 'GET',
        public readonly string $uri = '/',
        public readonly array $query = [],
        public readonly array $request = [],
        public readonly array $server = [],
        public readonly array $headers = [],
    ) {
    }

    /**
     * Build a Request instance from PHP superglobals.
     */
    public static function fromGlobals(): self
    {
        return new self(
            method: $_SERVER['REQUEST_METHOD'] ?? 'GET',
            uri: parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/',
            query: $_GET,
            request: $_POST,
            server: $_SERVER,
        );
    }
}
