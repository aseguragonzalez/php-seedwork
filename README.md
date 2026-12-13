# PHP SeedWork

[![Packagist Version](https://img.shields.io/packagist/v/aseguragonzalez/php-seedwork)](https://packagist.org/packages/aseguragonzalez/php-seedwork)
[![PHP](https://img.shields.io/packagist/php-v/aseguragonzalez/php-seedwork)](https://packagist.org/packages/aseguragonzalez/php-seedwork)
[![License: MIT](https://img.shields.io/packagist/l/aseguragonzalez/php-seedwork)](LICENSE)
[![CI](https://github.com/aseguragonzalez/php-seedwork/actions/workflows/ci.yml/badge.svg)](https://github.com/aseguragonzalez/php-seedwork/actions/workflows/ci.yml)
[![codecov](https://codecov.io/gh/aseguragonzalez/php-seedwork/branch/main/graph/badge.svg)](https://codecov.io/gh/aseguragonzalez/php-seedwork)
[![PHPStan](https://img.shields.io/badge/PHPStan-max-blue)](https://phpstan.org/)
[![PHP CS Fixer](https://img.shields.io/badge/style-PHP_CS_Fixer-brightgreen)](https://cs.symfony.com/)

DDD and Hexagonal (Clean) Architecture building blocks (aggregates, entities, value
objects, command/query handlers, etc).

## Goal

- **Unify patterns:** All domain and application code extends or implements
  SeedWork abstractions, keeping the codebase consistent and predictable.
- **Keep the domain pure:** Domain types depend only on SeedWork domain types;
  no framework or infrastructure in the domain layer.
- **Clear boundaries:** Application use cases are expressed as command handlers
  (writes) and query handlers (reads), with primitives-only DTOs at the port
  boundary.

See the [docs](docs/) for architecture and usage details.

## Architecture role

SeedWork sits between project conventions and application/domain code.

### Layers

- **Domain layer:** Extends SeedWork domain bases (`AggregateRoot`, `Entity`,
  `ValueObject`), raises `DomainEvent`, throws `\DomainException` (PHP stdlib) for
  domain failures, and defines repository interfaces extending `Repository`.
- **Application layer:** Use case interfaces extend `CommandHandler`
  or `QueryHandler` and implement `handle()`. Handlers
  implement those interfaces and depend on domain repository interfaces.
- **Infrastructure layer:** Implements `Repository` and `UnitOfWork`, wraps
  repositories in `DomainEventPublishingRepository` (which publishes the saved
  aggregate's events to a `DeferredDomainEventBus`), and builds the command bus with
  `CommandBusBuilder` (transaction, then domain event coordination). Controllers
  dispatch commands and queries through the buses.

## Requirements

- PHP 8.4 or later
- Composer 2.x
- Docker and Dev Container for development

## Installation

Install the package with Composer:

```bash
composer require aseguragonzalez/php-seedwork
```

## How to use

After installation, the library is available under the `SeedWork\` namespace.

- **[Component reference](docs/component-reference.md)** — All interfaces, base
  classes, and infrastructure components.
- **[Coding standards](docs/coding-standards.md)** — Conventions and do/don't
  guidelines.
- **[docs/examples/BankAccount/](docs/examples/BankAccount/)** — Full,
  tested example: aggregate, commands, a query, a domain event handler that
  publishes an integration event and schedules a background task, an in-memory
  unit of work, and the composition root.

Source and issue tracker: [php-seedwork](https://github.com/aseguragonzalez/php-seedwork).

## Claude Code plugin

This repository is also a Claude Code plugin marketplace. Its `php-seedwork` plugin adds a skill that tells Claude
which of the guides and example files Composer installs in `vendor/aseguragonzalez/php-seedwork/docs` to read when it
adds a command, query, event, task or repository, including in a repository with no code yet.

A product repository declares it in its committed `.claude/settings.json`:

```json
{
  "extraKnownMarketplaces": {
    "php-seedwork": {
      "source": { "source": "github", "repo": "aseguragonzalez/php-seedwork" }
    }
  },
  "enabledPlugins": {
    "php-seedwork@php-seedwork": true
  }
}
```

The settings apply once the folder is trusted. Each clone installs the plugin once:

```bash
claude plugin install php-seedwork@php-seedwork --scope project
```

`claude plugin marketplace add aseguragonzalez/php-seedwork --scope project` writes the marketplace entry for you.
The skill reads the docs from the installed package, so they match the version the repository depends on. Its eval
suite is in `claude-plugin/evals/` (`claude plugin eval ./claude-plugin --scaffold --allow-tools Write Edit`; the
scaffold needs PHP 8.4+ and Composer).

## Built with

- **PHP** 8.4
- **Composer** for dependency management
- **PHPUnit** for tests
- **PHPStan** level max for static analysis
- **PHP-CS-Fixer** for code style (`@PhpCsFixer` ruleset)

## Development

If you plan to contribute, please read [CONTRIBUTING.md](.github/CONTRIBUTING.md) and
[CODE_OF_CONDUCT.md](.github/CODE_OF_CONDUCT.md).

### GitHub CLI

Issues and pull requests are managed with the [GitHub CLI](https://cli.github.com/) (`gh`).
Install it and authenticate once:

```bash
gh auth login
```

See [CONTRIBUTING.md](.github/CONTRIBUTING.md#github-cli) for details.

### Dev container

All tooling (PHP, Composer, PHPStan, PHP-CS-Fixer, pre-commit) runs inside the dev container. Start it once from the project root:

```bash
devcontainer up --workspace-folder .
```

Then run any make target with:

```bash
devcontainer exec --workspace-folder . make <target>
```

**Debugging:** Xdebug listens on the default port **9003**. Configure your IDE or Xdebug client accordingly.

### Make targets

All targets must be run inside the dev container via `devcontainer exec --workspace-folder . make <target>`. Running them directly on the host will fail because the required tools (PHP, Composer, etc.) are only available inside the container.

- `make all` — Install deps, fix code style, and run the full check pipeline.
- `make check` — Layer boundary check + code style + static analysis + tests (no coverage). Run before every commit.
- `make install` — Install Composer dependencies.
- `make cs` — Check code style with PHP-CS-Fixer (dry-run).
- `make cs-fix` — Fix code style with PHP-CS-Fixer.
- `make stan` — Run PHPStan (level max).
- `make test` — Run PHPUnit with coverage report in `coverage/html/`.
- `make test-no-coverage` — Run PHPUnit without coverage (faster).
- `make test-examples` — Run the BankAccount example test suite.
- `make clean` — Remove vendor, coverage, and caches.
- `make create-package` — Build a zip archive in `dist/`.
- `make docs-serve` — Serve the documentation site locally on port 8001.

### Documentation site

The documentation portal uses [MkDocs Material](https://squidfunk.github.io/mkdocs-material/). Dependencies are installed automatically when the dev container is created.

**Serve locally:**

```bash
devcontainer exec --workspace-folder . make docs-serve
```

Then open **http://localhost:8001/php-seedwork/** in your browser. The dev container forwards port 8001 automatically; if you use VS Code with the Dev Containers extension the browser opens on its own.

The server watches for file changes and reloads the browser automatically. Press `Ctrl+C` to stop it.

## Releasing

Releases are fully automated via [semantic-release](https://semantic-release.gitbook.io).
No manual version bumps or CHANGELOG edits are needed.

- **Automatic:** Merging to `main` triggers the `release.yml` workflow. semantic-release
  analyses the commits since the last release, computes the next version following
  [Conventional Commits](https://www.conventionalcommits.org), updates `CHANGELOG.md`,
  creates a git tag, and publishes a GitHub Release.
- **Pre-release:** Trigger the `prerelease.yml` workflow manually (workflow dispatch)
  with a `preid` like `pr-42` or `beta`. This creates a tagged pre-release without
  touching `main`.

### Commit message convention

| Prefix | Effect |
|--------|--------|
| `fix:` | Patch release (0.0.x) |
| `feat:` | Minor release (0.x.0) |
| `feat!:` or `BREAKING CHANGE:` | Major release (x.0.0) |
| `chore:`, `docs:`, `test:` | No release |

An optional `(scope)` (e.g. `fix(ci):`, `build(deps):`) is allowed and purely informational
for the changelog — it never changes which release, if any, is triggered; only the type
prefix and `!`/`BREAKING CHANGE` do.

The PR title is also validated against Conventional Commits in CI.

## References

This package draws on the following literature and on the experience of building
solid, scalable, and maintainable systems in different stacks (PHP, C#, Python,
TypeScript).

- Eric Evans, *Domain-Driven Design: Tackling Complexity in the Heart
  of Software* [1]
- Vaughn Vernon, *Implementing Domain-Driven Design* [2]
- Robert C. Martin, *Clean Architecture: A Craftsman's Guide to Software Structure and Design* [3]
- .NET Microservices: Architecture for Containerized .NET Applications [4]
- Architecture Patterns with Python by Harry Percival [5]

## License

[MIT License](LICENSE). Copyright (c) 2026 Alfonso Segura.

[1]: https://www.amazon.es/Domain-Driven-Design-Tackling-Complexity-Software/dp/0321125215
[2]: https://www.amazon.es/Implementing-Domain-Driven-Design-Vaughn-Vernon/dp/0321834577
[3]: https://www.amazon.es/Clean-Architecture-Craftsmans-Software-Structure/dp/0134494164
[4]: https://learn.microsoft.com/en-us/dotnet/architecture/microservices/
[5]: https://www.oreilly.com/library/view/architecture-patterns-with/9781492052197/
