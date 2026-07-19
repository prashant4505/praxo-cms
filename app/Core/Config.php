<?php

declare(strict_types=1);

namespace Praxo\Core;

/**
 * Loads and provides dot-notation access to configuration files under
 * `config/`. Each file returns an array keyed by its own filename
 * (e.g. `config/app.php` is namespaced as `app`).
 */
class Config
{
    /** @var array<string, mixed> */
    protected array $items = [];

    public function __construct(protected readonly string $configPath)
    {
    }

    /**
     * Load all configuration files from the config path into memory.
     */
    public function load(): void
    {
        foreach (glob($this->configPath . '/*.php') ?: [] as $file) {
            $key = basename($file, '.php');
            $this->items[$key] = require $file;
        }
    }

    /**
     * Get a configuration value using dot notation (e.g. "app.name").
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $value = $this->items;

        foreach ($segments as $segment) {
            if (! is_array($value) || ! array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    /**
     * Set a configuration value at runtime using dot notation.
     */
    public function set(string $key, mixed $value): void
    {
        $segments = explode('.', $key);
        $items = &$this->items;

        foreach ($segments as $i => $segment) {
            if ($i === array_key_last($segments)) {
                $items[$segment] = $value;
                break;
            }

            if (! isset($items[$segment]) || ! is_array($items[$segment])) {
                $items[$segment] = [];
            }

            $items = &$items[$segment];
        }
    }
}
