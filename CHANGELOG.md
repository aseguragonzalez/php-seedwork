## [1.0.5](https://github.com/aseguragonzalez/php-seedwork/compare/v1.0.4...v1.0.5) (2026-12-13)

### Bug Fixes

* state who publishes integration events and who schedules tasks ([#165](https://github.com/aseguragonzalez/php-seedwork/issues/165)) ([84daa35](https://github.com/aseguragonzalez/php-seedwork/commit/84daa3500b9efa33a6719fcd7e9856c9eb3c971a))

## [1.0.4](https://github.com/aseguragonzalez/php-seedwork/compare/v1.0.3...v1.0.4) (2026-12-13)

### Bug Fixes

* align the docs and the BankAccount example with the public API ([#157](https://github.com/aseguragonzalez/php-seedwork/issues/157)) ([1701d1c](https://github.com/aseguragonzalez/php-seedwork/commit/1701d1c2a7e9a568a3df4ce4f72946abd90d21fb))

## [1.0.3](https://github.com/aseguragonzalez/php-seedwork/compare/v1.0.2...v1.0.3) (2026-09-27)


### Bug Fixes

* roll back the unit of work when a command returns a failed result ([#111](https://github.com/aseguragonzalez/php-seedwork/issues/111)) ([986e561](https://github.com/aseguragonzalez/php-seedwork/commit/986e56113c1f29e074a92ec69ada4a68632ace13))

## [1.0.2](https://github.com/aseguragonzalez/php-seedwork/compare/v1.0.1...v1.0.2) (2026-08-15)


### Bug Fixes

* guard DeferredDomainEventBus against reentrant dispatch ([#99](https://github.com/aseguragonzalez/php-seedwork/issues/99)) ([4a7554c](https://github.com/aseguragonzalez/php-seedwork/commit/4a7554c3b5a48d158022f7d3c66ce4f9351118e8))

## [1.0.1](https://github.com/aseguragonzalez/php-seedwork/compare/v1.0.0...v1.0.1) (2026-08-08)


### Bug Fixes

* **ci:** stop blocking every PR on a required check that only some PRs trigger ([#93](https://github.com/aseguragonzalez/php-seedwork/issues/93)) ([0c7462f](https://github.com/aseguragonzalez/php-seedwork/commit/0c7462f3ae197240b09fabce511ce604145b5cfb))

## [1.0.0](https://github.com/aseguragonzalez/php-seedwork/compare/v0.9.1...v1.0.0) (2026-07-31)


### ⚠ BREAKING CHANGES

* make DomainEventPublishingRepository abstract (#66)

### Bug Fixes

* make DomainEventPublishingRepository abstract ([#66](https://github.com/aseguragonzalez/php-seedwork/issues/66)) ([645b827](https://github.com/aseguragonzalez/php-seedwork/commit/645b827222403c1569e916be1cb65522a89a012c))

## [0.9.1](https://github.com/aseguragonzalez/php-seedwork/compare/v0.9.0...v0.9.1) (2026-07-31)


### Bug Fixes

* chain docs deploy after release to remove version race ([#60](https://github.com/aseguragonzalez/php-seedwork/issues/60)) ([2aa9e6b](https://github.com/aseguragonzalez/php-seedwork/commit/2aa9e6b61dbbb2d2e1f61a380cc0a637320dd43d))

# [0.9.0](https://github.com/aseguragonzalez/php-seedwork/compare/v0.8.0...v0.9.0) (2026-07-31)


### Features

* add optional TPayload generic to BackgroundTask and IntegrationEvent ([#59](https://github.com/aseguragonzalez/php-seedwork/issues/59)) ([c87ec98](https://github.com/aseguragonzalez/php-seedwork/commit/c87ec98fac64c82a963130c4b44bdce93bc1d4f4))

# [0.8.0](https://github.com/aseguragonzalez/php-seedwork/compare/v0.7.0...v0.8.0) (2026-05-24)


### Features

* Update coding standards documentation ([#33](https://github.com/aseguragonzalez/php-seedwork/issues/33)) ([b6b5def](https://github.com/aseguragonzalez/php-seedwork/commit/b6b5defc820e679211aeddd7cbbfebbcdddf8bcc))

# [0.7.0](https://github.com/aseguragonzalez/php-seedwork/compare/v0.6.0...v0.7.0) (2026-05-17)


### Features

* validate Command and Query on instantiation, remove validation bus decorators ([#32](https://github.com/aseguragonzalez/php-seedwork/issues/32)) ([1698c71](https://github.com/aseguragonzalez/php-seedwork/commit/1698c71ef522faed562d6e08f2dcb94733d3ca88))

# [0.6.0](https://github.com/aseguragonzalez/php-seedwork/compare/v0.5.0...v0.6.0) (2026-05-16)


### Features

* rename Result::isFail() to isFailed() for API consistency ([#31](https://github.com/aseguragonzalez/php-seedwork/issues/31)) ([480360e](https://github.com/aseguragonzalez/php-seedwork/commit/480360e852f892aa9e77cd87642c729d5371c431))

# [0.5.0](https://github.com/aseguragonzalez/php-seedwork/compare/v0.4.0...v0.5.0) (2026-05-16)


### Features

* align PHP seedwork API with TypeScript and Python counterparts ([#29](https://github.com/aseguragonzalez/php-seedwork/issues/29)) ([ed10706](https://github.com/aseguragonzalez/php-seedwork/commit/ed10706fca043a2ef59640a589a0aa20fe854d0f))

### Features

# [0.4.0](https://github.com/aseguragonzalez/php-seedwork/compare/v0.3.0...v0.4.0) (2026-05-15)


### Features

* release 0.3.0 ([#26](https://github.com/aseguragonzalez/php-seedwork/issues/26)) ([9df28c7](https://github.com/aseguragonzalez/php-seedwork/commit/9df28c7abc995b900cc8b6d98730d26f9a7fc849))

# [0.3.0](https://github.com/aseguragonzalez/php-seedwork/compare/v0.2.0...v0.3.0) (2026-05-14)


### Features

* release 0.3.0 ([b329a47](https://github.com/aseguragonzalez/php-seedwork/commit/b329a478cec7690c52d6700e0f8f3713f16ee58f))

# [0.2.0](https://github.com/aseguragonzalez/php-seedwork/compare/v0.1.1...v0.2.0) (2026-05-07)


### Features

* align with ts-seedwork — semantic release, new building blocks and repo config ([#23](https://github.com/aseguragonzalez/php-seedwork/issues/23)) ([f774a3f](https://github.com/aseguragonzalez/php-seedwork/commit/f774a3f40b35628aa2f67bf27d48323baa6e59ea))

### Changed

- **Dependencies:** Bumped `friendsofphp/php-cs-fixer` from 3.94.2 to 3.95.1.

## [0.1.1] - 2026-02-27

### Changed

- **Documentation:** Updated CLAUDE instructions for downstream projects.
- **Dependencies:** Updated dependencies to the latest versions.

## [0.1.0] - 2026-02-27

### Changed

- **Documentation:** Updated examples and fixtures for downstream projects.
- **Documentation:** Updated Cursor rules for downstream projects.
- **Documentation:** Updated Copilot instructions for downstream projects.

## [0.0.0-alpha] - 2026-02-22

### Changed

- **Domain layer:** `AggregateRoot`, `Entity`, `ValueObject`, `EntityId`, `EventId`;
  `DomainEvent`; `Repository`, `UnitOfWork`, `AggregateObtainer`; exceptions
  `DomainException`, `ValueException`, `NotFoundResource`.
- **Application layer:** `Command`, `CommandBus`, `CommandHandler`; `Query`,
  `QueryBus`, `QueryHandler`, `QueryResult`; `DomainEventBus`, `DomainEventHandler`.
- **Infrastructure layer:** `ContainerCommandBus`, `ContainerQueryBus`;
  `TransactionalCommandBus`; `DeferredDomainEventBus`, `DomainEventFlushCommandBus`.
- **Documentation:** Component reference, coding standards, best practices;
  BankAccount fixture example (docs/examples/BankAccount/).

[Unreleased]: https://github.com/aseguragonzalez/php-seedwork/compare/v0.1.1...HEAD
[0.1.1]: https://github.com/aseguragonzalez/php-seedwork/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/aseguragonzalez/php-seedwork/releases/tag/v0.1.0
[0.0.0-alpha]: https://github.com/aseguragonzalez/php-seedwork/releases/tag/v0.0.0-alpha
