<?php

declare(strict_types=1);

namespace Praxo\Core;

use Praxo\App\Contracts\ThemeInterface;

/**
 * Discovers and switches between themes from the `themes/` directory.
 *
 * The active theme supplies view/template resolution paths and public
 * assets for the front end, and will later expose the drag-and-drop
 * page builder's renderable component registry.
 */
class ThemeManager
{
    /** @var array<string, ThemeInterface> */
    protected array $themes = [];

    protected ?string $activeThemeId = null;

    public function __construct(
        protected readonly Application $app,
        protected readonly string $themesPath,
    ) {
    }

    public function register(ThemeInterface $theme): void
    {
        $this->themes[$theme->id()] = $theme;
    }

    public function activate(string $id): void
    {
        if (! isset($this->themes[$id])) {
            throw new \InvalidArgumentException("Theme [{$id}] is not registered.");
        }

        $this->activeThemeId = $id;
    }

    public function active(): ?ThemeInterface
    {
        return $this->activeThemeId !== null ? $this->themes[$this->activeThemeId] : null;
    }

    /**
     * @return array<string, ThemeInterface>
     */
    public function all(): array
    {
        return $this->themes;
    }
}
