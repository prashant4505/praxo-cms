<?php

declare(strict_types=1);

namespace Praxo\Support;

/**
 * Small collection of string helpers used across core, modules, plugins
 * and themes. Grown as real needs arise rather than pre-built out.
 */
final class Str
{
    private function __construct()
    {
    }

    public static function slug(string $value, string $separator = '-'): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', $separator, $value) ?? '';

        return trim($value, $separator);
    }

    public static function studly(string $value): string
    {
        $words = preg_split('/[-_\s]+/', $value) ?: [];

        return implode('', array_map(ucfirst(...), array_filter($words)));
    }
}
