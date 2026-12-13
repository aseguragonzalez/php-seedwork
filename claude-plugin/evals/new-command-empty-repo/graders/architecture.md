---
type: llm
---

The files follow the package's architecture:

- Every class extending a SeedWork base (`Command`, `AggregateRoot`, `ValueObject`, `DomainEvent`) is declared
  `readonly`, and its constructor calls `parent::__construct()` after its fields are set.
- The command extends `SeedWork\Application\Command` and throws `ValidationErrors` from `validate()`.
- The handler implements `CommandHandler` (directly or through a use-case interface) with
  `handle(Command $command): void` narrowed by a `@param` docblock, loads or creates the aggregate and calls `save()`,
  with no business rules of its own.
- The aggregate extends `AggregateRoot`, records a past-tense domain event built on `DomainEvent`, returns new
  instances instead of mutating itself, and has a `build()`-style factory that records no events.
- Business-rule violations are named `\DomainException` subclasses, one per rule, without an `Exception` suffix.
- The handler is named `<UseCase>Handler` next to `<UseCase>Command`.
- Domain code imports nothing from the application or infrastructure namespaces, and the composition root sits
  outside the domain and application layers.
- The command bus is built with `CommandBusBuilder` over a `RegistryCommandBus`, the repository is wrapped in a
  subclass of `DomainEventPublishingRepository`, and `withDomainEventCoordination` is declared (after
  `withTransaction` when there is one).
- The in-memory repository stores the aggregate without its pending events.
