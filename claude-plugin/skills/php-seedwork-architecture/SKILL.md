---
name: php-seedwork-architecture
description: Use when writing or changing code in a PHP project that depends on aseguragonzalez/php-seedwork (namespace SeedWork\), or when starting a new product on that stack (DDD, CQRS, hexagonal) - adding a command, query, aggregate, domain event, integration event, background task, outbox, repository or unit of work, wiring the composition root, or writing their tests. Tells you which of the package's installed guides and example files to read for the task.
---

# php-seedwork architecture

Composer installs the package's guides and a complete, tested example next to its code. Read them from there rather
than from memory: they match the installed version.

```
vendor/aseguragonzalez/php-seedwork/docs/
  best-practices.md        design rules: layers, aggregates, CQRS, domain vs integration events vs tasks
  coding-standards.md      how each building block is written, naming, PHPStan generics
  component-reference.md   every class and interface with its behaviour, plus the SeedWork\Testing doubles
  architecture.md          service anatomy: API, subscriber, publisher, worker, outbox, idempotency, tracing
  getting-started.md       the smallest end-to-end walkthrough
  examples/BankAccount/    Domain/, Application/, Infrastructure/, CompositionRoot.php, Tests/
```

If `vendor/` isn't installed yet, run `composer install` first. The same files are at
https://github.com/aseguragonzalez/php-seedwork/tree/main/docs (latest version, not necessarily the installed one).
When a guide and `vendor/aseguragonzalez/php-seedwork/src/` disagree, the source wins.

When the repository has no code of its own yet, take `examples/BankAccount/` as the structural reference: its folder
layout, one folder per use case under `Application/` (`<UseCase>` interface, `<UseCase>Command` or `<UseCase>Query`,
`<UseCase>Handler`), one exception class per domain rule named after the rule with no `Exception` suffix, background
task types in kebab-case namespaced by bounded context, and a composition root outside the layers. The full
list is coding-standards "Naming Conventions". When the repository already has code, follow its existing conventions first and use the docs for
what it doesn't show.

## What to read for each task

Paths below are relative to `docs/`; `example/` means `examples/BankAccount/`.

| Task | Example files | Guide sections |
| --- | --- | --- |
| New command | `example/Application/OpenAccount/`, `example/Tests/OpenAccountHandlerTest.php` | coding-standards "Command and CommandHandler"; best-practices 3.1, 3.5, 3.7 |
| New query | `example/Application/GetBankAccountStatus/`, `example/Tests/GetBankAccountStatusHandlerTest.php` | coding-standards "Query and QueryHandler"; best-practices 3.2, 3.6 |
| New aggregate, entity or value object | `example/Domain/Entities/`, `example/Domain/ValueObjects/`, `example/Domain/Exceptions/` | coding-standards "Domain Layer"; best-practices 2.1-2.3 |
| New domain event and its handler | `example/Domain/Events/`, `example/Application/AccountOpened/` | coding-standards "Aggregate and Domain Events", "DomainEventHandler"; best-practices 2.4, 4.1, 4.4 |
| Integration event | `example/Application/AccountOpened/AccountOpenedIntegrationEvent.php`, `example/Application/RequestContext.php` | coding-standards "Integration Events", "Execution context"; architecture 4 |
| Background task | `example/Application/SendWelcomeEmail/` | coding-standards "Background Tasks"; best-practices 4.3; architecture 2.7 |
| Outbox (publisher, worker) | none; the example uses the in-memory doubles | component-reference "IntegrationEventOutboxRecord / IntegrationEventOutboxRepository", "TaskOutboxRecord / TaskOutboxRepository"; architecture 2.5, 2.7, 3.1 |
| Repository or unit of work | `example/Domain/Repositories/`, `example/Infrastructure/` | component-reference "Repository", "UnitOfWork", "TransactionalCommandBus", "DomainEventPublishingRepository" |
| Composition root, bus wiring | `example/CompositionRoot.php`, `example/Tests/CompositionRootTest.php` | coding-standards "DomainEventBus Wiring", "CommandBusBuilder — Full Wiring" |
| Tests | `example/Tests/` | component-reference "Testing" |
| Choosing event, integration event or task | - | best-practices 4.4 (decision guide) |

## Where order matters

Wiring a command bus with `CommandBusBuilder`: the first step declared is the outermost decorator. Declare
`->withTransaction($unitOfWork)` before `->withDomainEventCoordination($domainEventBus)`, so domain event handlers, and
the outbox writes they make, run inside the transaction, before the commit. `use()` steps follow the same rule.

Publishing an integration event or scheduling a background task: both go to the outbox inside the command's
transaction. Only a domain event handler publishes an integration event, translating a real domain event; a command
handler never does (if it seems to need one, the aggregate should raise the domain event, or nothing is sent). A task
is scheduled by whoever needs it: the command handler when it is part of the use case, a domain event handler when it
reacts to a domain fact. Never invent a domain event to trigger either. Side effects outside the database always go
through a task. Details: best-practices 3.4 and 4.4.

Adding a domain event handler: subscribe it on the `DeferredDomainEventBus` in the composition root, the same instance
the `DomainEventPublishingRepository` subclass publishes to.

## Gotchas

- Without `->withDomainEventCoordination()` nothing dispatches the buffer: handlers never run.
- A repository's `save()` has to store the aggregate without its events (rebuild it with the aggregate's `build()`
  factory), or the next command loads the old events and publishes them again. `SeedWork\Testing\InMemoryRepository`
  stores them as saved, which is why the example writes its own in-memory repository.
- A domain event handler may change another aggregate of the same module (other modules: publish an integration
  event). Save it through the undecorated repository: `DeferredDomainEventBus` runs no further rounds, and `publish()`
  during `dispatch()` throws `\LogicException`. The events that aggregate raises are then never dispatched; if they
  need handlers, schedule a task for that change instead.
- `DeferredDomainEventBus`, the unit of work's session and the request context are instance state: build them per
  request, never as container singletons in a long-running worker (Swoole, RoadRunner, FrankenPHP worker mode).
- Only a `\DomainException` thrown by a command handler becomes `Result::failed()`; its code is the short class name in
  snake_case (`InsufficientFunds` → `insufficient_funds`), so name one class per rule. `ValidationErrors` is thrown by the command or query constructor, before the
  bus. The query bus maps nothing, and a `\ValueError` from `Enum::from()` escapes both buses: validate input in the
  command or query's `validate()`.
- The base classes are `readonly`: subclasses must be declared `readonly`. `AggregateRoot`, `Entity`, `ValueObject`,
  `Command` and `Query` call `validate()` from their constructor, so promote the subclass's fields and call
  `parent::__construct()` last.
- `handle()` keeps the base parameter type (`Command`, `Query`, `DomainEvent`, `BackgroundTask`, `IntegrationEvent`);
  narrowing it is a fatal error. Narrow with a `@param` docblock.
- `DomainEventPublishingRepository` is abstract: extend it with a class that also implements your domain repository
  interface, so handlers keep depending on the domain port.
- The domain event bus routes by the event's exact class: a handler subscribed to a parent class receives nothing.
- The outbox repositories have to write through the unit of work's connection; otherwise the outbox record isn't
  atomic with the aggregate.
