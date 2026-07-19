<?php

declare(strict_types=1);

namespace Praxo\App\Contracts;

/**
 * Contract for front-end themes discovered from the `themes/` directory.
 *
 * Themes are responsible for presentation only: templates, assets and
 * (in future) the drag-and-drop page builder's renderable components.
 */
interface ThemeInterface
{
    /**
     * Unique, machine-readable theme identifier (e.g. "praxo-default").
     */
    public function id(): string;

    /**
     * Human-readable theme name.
     */
    public function name(): string;

    /**
     * Semantic version of the theme.
     */
    public function version(): string;

    /**
     * Absolute path to the theme's views directory.
     */
    public function viewsPath(): string;

    /**
     * Absolute path to the theme's public assets directory.
     */
    public function assetsPath(): string;
}
