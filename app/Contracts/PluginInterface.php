<?php

declare(strict_types=1);

namespace Praxo\App\Contracts;

/**
 * Contract for third-party plugins distributed via the future marketplace.
 *
 * Plugins are discovered from the `plugins/` directory by the
 * PluginManager and are expected to be self-contained: they may hook
 * into events, register routes, and provide their own service providers,
 * but must not modify core files.
 */
interface PluginInterface
{
    /**
     * Unique, machine-readable plugin identifier (e.g. "acme/seo-toolkit").
     */
    public function id(): string;

    /**
     * Human-readable plugin name.
     */
    public function name(): string;

    /**
     * Semantic version of the plugin.
     */
    public function version(): string;

    /**
     * Minimum Praxo CMS version required by this plugin.
     */
    public function requiresAtLeast(): string;

    /**
     * Called when the plugin is activated.
     */
    public function activate(): void;

    /**
     * Called when the plugin is deactivated.
     */
    public function deactivate(): void;

    /**
     * Called once when the plugin is booted with the application.
     */
    public function boot(): void;
}
