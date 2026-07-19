<p align="center">
  <img src="https://placehold.co/160x160?text=Praxo" alt="Praxo CMS logo placeholder" width="120">
</p>

<h1 align="center">Praxo CMS</h1>

<p align="center">
  A modern, extensible, drag-and-drop CMS built for developers and creators.
</p>

<p align="center">
  <img alt="PHP Version" src="https://img.shields.io/badge/php-%3E%3D8.3-777bb4">
  <img alt="License" src="https://img.shields.io/badge/license-MIT-blue">
  <img alt="Status" src="https://img.shields.io/badge/status-early--development-orange">
</p>

---

## Introduction

Praxo CMS is an open-source content management system built from the
ground up around a modular, plugin-based, event-driven architecture.
Where legacy PHP CMSes bolt extensibility on after the fact, Praxo is
designed so that modules, plugins, themes, and a drag-and-drop page
builder are first-class citizens from day one — not future refactors.

It targets two audiences at once: developers who want a clean,
PSR-compliant, dependency-injection-friendly codebase to build on, and
creators who want a fast, intuitive editing experience without touching
code.

## Vision

- **Extensible by default** — every core behaviour is reachable through
  a service container, an event/hook system, or a service provider, so
  extending Praxo never means patching core.
- **Developer-first architecture, creator-first UX** — clean PSR-4/PSR-12
  PHP underneath, a drag-and-drop builder on top.
- **API-native** — usable as a traditional themed CMS or in headless
  mode via REST/GraphQL, without a fork.
- **Sustainable open source** — a permissive MIT license and an
  architecture stable enough to support a long-lived plugin/theme
  marketplace.

## Features (Current)

This repository currently contains the **foundational architecture**
only. No business logic, admin UI, or persistence layer has been
implemented yet.

- PSR-4 autoloading with a clear, layered `app/` structure
- Dependency injection container with constructor autowiring
- Application kernel with a service provider lifecycle (`register` / `boot`)
- Event dispatcher plus a familiar actions/filters hook API
- Configuration loader (dot-notation access to `config/*.php`)
- Seams for a Router, an HTTP Kernel/middleware pipeline, Modules,
  Plugins, and Themes — ready to be built out without core rewrites
- PHPUnit test scaffolding

## Roadmap

- [ ] HTTP router and middleware pipeline
- [ ] Database layer (query builder + migrations)
- [ ] Authentication and permissions/roles
- [ ] Module, plugin and theme discovery/loading
- [ ] REST API
- [ ] GraphQL API
- [ ] CLI command runner
- [ ] Queue and job workers
- [ ] Task scheduler
- [ ] File manager / media library
- [ ] Drag-and-drop page builder
- [ ] Form builder
- [ ] Plugin/theme marketplace
- [ ] Multi-language (i18n/l10n) support
- [ ] Multi-site support
- [ ] Headless mode

## Installation

### Requirements

- PHP >= 8.3
- [Composer](https://getcomposer.org/)
- A web server (Nginx, Apache, or the PHP built-in server) pointed at `public/`

### Composer Installation

```bash
git clone https://github.com/praxo/praxo-cms.git
cd praxo-cms
composer install
```

Serve the application with PHP's built-in server for local development:

```bash
php -S localhost:8000 -t public
```

Then visit `http://localhost:8000` to see the welcome page.

Run the test suite with:

```bash
composer test
```

## Directory Structure

```
praxo-cms/
├── app/
│   ├── Core/           # Application kernel, container, router, managers
│   ├── Http/            # Request/Response, Kernel, Controllers, Middleware
│   ├── Providers/       # Service providers
│   ├── Services/        # Application services
│   ├── Contracts/       # Interfaces implemented across the framework
│   ├── Events/          # Event/lifecycle classes
│   ├── Exceptions/      # Exception types and handler
│   ├── Helpers/         # Global helper functions
│   └── Support/         # Framework-agnostic utility classes
├── bootstrap/           # Application bootstrapping (bootstrap/app.php)
├── config/              # Configuration files (app, database, modules)
├── public/              # Web server document root, index.php
├── routes/              # Route definitions (web, api)
├── resources/           # Views and language files
├── storage/             # Cache, logs, sessions, uploads (git-ignored contents)
├── modules/             # First-party, core-adjacent modules
├── plugins/             # Third-party plugins
├── themes/              # Front-end themes
├── tests/               # PHPUnit unit and feature tests
├── composer.json
├── phpunit.xml
└── README.md
```

## Contributing

Praxo CMS is early-stage and the architecture is still settling —
issues, discussions, and pull requests are welcome. Please:

1. Open an issue to discuss significant changes before submitting a PR.
2. Follow PSR-4 and PSR-12 coding standards.
3. Keep changes focused; avoid bundling unrelated refactors.
4. Add or update tests for behavioural changes.

## License

Praxo CMS is open-source software licensed under the [MIT license](LICENSE).

## Future Plans

Beyond the roadmap above, Praxo CMS aims to become a genuine
alternative to legacy PHP CMSes by combining a clean, modern codebase
with a best-in-class visual editing experience — including a full
drag-and-drop page/form builder, a first-party plugin/theme
marketplace, and native multi-site and headless deployment modes,
all without sacrificing developer ergonomics.
