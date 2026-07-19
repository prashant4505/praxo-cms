<?php

declare(strict_types=1);

namespace Praxo\App\Http;

/**
 * Represents an outgoing HTTP response.
 *
 * Minimal data holder for now; content negotiation (JSON for the future
 * REST/GraphQL layer vs. HTML for themes) will build on top of this.
 */
final class Response
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        public readonly string $content = '',
        public readonly int $status = 200,
        public readonly array $headers = [],
    ) {
    }

    /**
     * Send the response to the client.
     */
    public function send(): void
    {
        http_response_code($this->status);

        foreach ($this->headers as $name => $value) {
            header("{$name}: {$value}");
        }

        echo $this->content;
    }
}
