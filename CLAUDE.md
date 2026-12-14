# php-seedwork

`aseguragonzalez/php-seedwork`: DDD and Hexagonal Architecture building blocks published to Packagist. Every public or
protected signature is a contract for the projects that extend it.

## Environment and checks

Run `make`, `composer` and `pre-commit` inside the devcontainer (`devcontainer up --workspace-folder .`, then
`devcontainer exec --workspace-folder . make <target>`): the host has no PHP or Composer, and the pre-commit PHP hooks
call `make cs` / `make stan`. `git` and `gh` run on the host.

- The devcontainer runs PHP 8.5; CI, `composer.json` (`config.platform`) and PHPStan (`phpVersion`) target 8.4. Don't
  use 8.5-only features.
- CI runs `make cs`, `make stan`, `make test` and `make test-examples`. `make check` covers the first three plus the
  check that `tests/` doesn't import `Examples\`; the example suite needs `make test-examples` on its own.
- `tests/` and `docs/examples/BankAccount/Tests` are separate suites: library tests don't use the example's classes.

## Architecture and standards

The shipped docs are the source of truth: `docs/best-practices.md`, `docs/coding-standards.md`,
`docs/component-reference.md`, `docs/architecture.md`, and `docs/examples/BankAccount/` as the reference
implementation. The `claude-plugin/` skill indexes them for consuming projects. A public API change updates
`docs/component-reference.md`, and the example when it adds a building block.

## Releases

semantic-release (`conventionalcommits` preset) tags a release on every push to `main`; Packagist installs the tag's
dist, filtered by `.gitattributes` `export-ignore`. `main` only squash-merges with the pull request title as the whole
commit message, so pick the title's type by what reaches the dist:

- `fix:` / `feat:`: `src/` behaviour changed. A breaking change (required parameter added, class renamed, return type
  changed) takes `!` in the title (`feat!:`, `fix!:`); a `BREAKING CHANGE:` footer never reaches `main`.
- `fix:`: shipped docs changed (`docs/*.md`, `docs/examples/`), so they get a patch release.
- `docs:`: `README.md`, `CLAUDE.md` or `docs/` files the dist excludes. `README.md` ships too, but the plugin skill
  doesn't read it and a README-only change goes out with the next release.
- `chore:` for `.claude/` and `claude-plugin/` (export-ignored); `ci:`, `build:`, `test:`, `refactor:` don't release.
  `perf:` releases a patch.

Bump `claude-plugin/.claude-plugin/plugin.json` `version` whenever the skill changes: installed plugins are cached by
version.
