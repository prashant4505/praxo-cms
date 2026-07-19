<?php

declare(strict_types=1);

/**
 * Global helper functions, autoloaded via Composer's "files" autoload.
 *
 * Kept intentionally small at this stage; framework-wide helpers such as
 * config()/app() will be added once the Application is exposed through a
 * global accessor.
 */

if (! function_exists('env')) {
    /**
     * Read an environment variable, with an optional default.
     */
    function env(string $key, mixed $default = null): mixed
    {
        $value = getenv($key);

        return $value === false ? $default : $value;
    }
}
