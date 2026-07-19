<?php

declare(strict_types=1);

namespace Praxo\Core;

use Praxo\App\Contracts\PluginInterface;

/**
 * Discovers, activates and boots plugins from the `plugins/` directory.
 *
 * Plugins are third-party extensions distributed via the future
 * marketplace. Discovery and dependency/version resolution are left
 * unimplemented until the plugin manifest format is finalised.
 */
class PluginManager
{
    /** @var array<string, PluginInterface> */
    protected array $plugins = [];

    /** @var array<string, bool> */
    protected array $active = [];

    public function __construct(
        protected readonly Application $app,
        protected readonly string $pluginsPath,
    ) {
    }

    public function register(PluginInterface $plugin): void
    {
        $this->plugins[$plugin->id()] = $plugin;
    }

    public function activate(string $id): void
    {
        $this->plugins[$id]?->activate();
        $this->active[$id] = true;
    }

    public function deactivate(string $id): void
    {
        $this->plugins[$id]?->deactivate();
        unset($this->active[$id]);
    }

    public function isActive(string $id): bool
    {
        return $this->active[$id] ?? false;
    }

    /**
     * Boot every currently active plugin.
     */
    public function bootActive(): void
    {
        foreach (array_keys($this->active) as $id) {
            $this->plugins[$id]->boot();
        }
    }

    /**
     * @return array<string, PluginInterface>
     */
    public function all(): array
    {
        return $this->plugins;
    }
}
