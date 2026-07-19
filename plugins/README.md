# Plugins

Third-party extensions, installed manually or (in future) via the Praxo
CMS marketplace. Each plugin implements
`Praxo\App\Contracts\PluginInterface` and is discovered/activated by
`Praxo\Core\PluginManager`. Plugins must not modify core files.

This directory is intentionally empty in the base install.
