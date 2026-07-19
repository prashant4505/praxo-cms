<?php

declare(strict_types=1);

namespace Praxo\App\Contracts;

/**
 * Contract for first-party or third-party modules.
 *
 * A module is a self-contained unit of core-adjacent functionality
 * (e.g. Media Library, Users, Taxonomy) discovered from the `modules/`
 * directory and registered into the application by the ModuleManager.
 */
interface ModuleInterface
{
    /**
     * Unique, machine-readable module identifier (e.g. "media-library").
     */
    public function id(): string;

    /**
     * Human-readable module name.
     */
    public function name(): string;

    /**
     * Semantic version of the module.
     */
    public function version(): string;

    /**
     * Service providers contributed by this module.
     *
     * @return array<class-string<ServiceProviderInterface>>
     */
    public function providers(): array;

    /**
     * Called once when the module is registered with the application.
     */
    public function register(): void;
}
