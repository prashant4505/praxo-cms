<?php

declare(strict_types=1);

namespace Praxo\Core;

use Praxo\App\Contracts\ModuleInterface;

/**
 * Discovers and registers modules from the `modules/` directory.
 *
 * A module is first-party, core-adjacent functionality (Media Library,
 * Users, Taxonomy, ...) that ships its own service providers. Discovery
 * (scanning `modules/*\/module.json` or similar) is left unimplemented
 * until the module packaging format is finalised.
 */
class ModuleManager
{
    /** @var array<string, ModuleInterface> */
    protected array $modules = [];

    public function __construct(
        protected readonly Application $app,
        protected readonly string $modulesPath,
    ) {
    }

    public function register(ModuleInterface $module): void
    {
        $this->modules[$module->id()] = $module;
        $module->register();
    }

    public function has(string $id): bool
    {
        return isset($this->modules[$id]);
    }

    public function get(string $id): ?ModuleInterface
    {
        return $this->modules[$id] ?? null;
    }

    /**
     * @return array<string, ModuleInterface>
     */
    public function all(): array
    {
        return $this->modules;
    }
}
