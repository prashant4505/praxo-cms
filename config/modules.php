<?php

declare(strict_types=1);

/**
 * Extension points: modules, plugins and themes.
 *
 * Discovery is manifest-driven in the future (each module/plugin/theme
 * ships its own descriptor); for now this file only records the paths
 * scanned and which ones are explicitly enabled.
 */
return [

    'modules' => [
        'path' => __DIR__ . '/../modules',
        'enabled' => [],
    ],

    'plugins' => [
        'path' => __DIR__ . '/../plugins',
        'active' => [],
    ],

    'themes' => [
        'path' => __DIR__ . '/../themes',
        'active' => env('ACTIVE_THEME', 'praxo-default'),
    ],

];
