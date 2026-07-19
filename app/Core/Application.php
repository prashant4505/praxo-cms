<?php

declare(strict_types=1);

namespace Praxo\Core;

use Praxo\App\Contracts\EventDispatcherInterface;
use Praxo\App\Contracts\ServiceProviderInterface;
use Praxo\App\Events\ApplicationBooted;
use Praxo\App\Events\ApplicationBooting;

/**
 * The Praxo CMS application kernel.
 *
 * Extends the base Container so every part of the framework — core,
 * modules, plugins and themes — resolves its dependencies through the
 * same instance. Owns the lifecycle of service providers and the
 * core managers (config, events/hooks, router, modules, plugins, themes).
 */
class Application extends Container
{
    protected const VERSION = '0.1.0-dev';

    protected bool $booted = false;

    /** @var array<class-string<ServiceProviderInterface>, ServiceProviderInterface> */
    protected array $providers = [];

    public function __construct(
        protected readonly string $basePath,
    ) {
        $this->registerBaseBindings();
    }

    public static function version(): string
    {
        return self::VERSION;
    }

    public function basePath(string $path = ''): string
    {
        return rtrim($this->basePath, '/') . ($path !== '' ? '/' . ltrim($path, '/') : '');
    }

    public function configPath(string $path = ''): string
    {
        return $this->basePath('config' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
    }

    public function storagePath(string $path = ''): string
    {
        return $this->basePath('storage' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
    }

    /**
     * Bind the application itself and its core services into the container.
     */
    protected function registerBaseBindings(): void
    {
        $this->instance(Application::class, $this);
        $this->instance(static::class, $this);

        $this->singleton(Config::class, fn (): Config => new Config($this->configPath()));
        $this->singleton(EventDispatcherInterface::class, EventDispatcher::class);
        $this->singleton(HookManager::class);
        $this->singleton(Router::class);
        $this->singleton(ModuleManager::class, fn (): ModuleManager => new ModuleManager($this, $this->basePath('modules')));
        $this->singleton(PluginManager::class, fn (): PluginManager => new PluginManager($this, $this->basePath('plugins')));
        $this->singleton(ThemeManager::class, fn (): ThemeManager => new ThemeManager($this, $this->basePath('themes')));

        $this->make(Config::class)->load();
    }

    /**
     * Register a service provider with the application.
     */
    public function register(string $provider): ServiceProviderInterface
    {
        if (isset($this->providers[$provider])) {
            return $this->providers[$provider];
        }

        /** @var ServiceProviderInterface $instance */
        $instance = new $provider($this);
        $instance->register();

        return $this->providers[$provider] = $instance;
    }

    /**
     * Boot the application: boot all registered providers, active plugins,
     * and dispatch the boot lifecycle events.
     */
    public function boot(): void
    {
        if ($this->booted) {
            return;
        }

        /** @var EventDispatcherInterface $events */
        $events = $this->make(EventDispatcherInterface::class);
        $events->dispatch(new ApplicationBooting($this));

        foreach ($this->providers as $provider) {
            $provider->boot();
        }

        $this->make(PluginManager::class)->bootActive();

        $this->booted = true;

        $events->dispatch(new ApplicationBooted($this));
    }

    public function isBooted(): bool
    {
        return $this->booted;
    }
}
