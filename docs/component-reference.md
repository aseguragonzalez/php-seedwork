# Component Reference

All components live under the `SeedWork\` namespace (Domain, Application, Infrastructure, and Testing for test doubles).

The abstract base classes (`AggregateRoot`, `Entity`, `ValueObject`, `DomainEvent`, `Command`, `Query`,
`IntegrationEvent`, `BackgroundTask`) are `readonly` classes, so every subclass must be declared `readonly` too
(PHP rejects a non-readonly class extending a readonly one).

## Domain layer

### AggregateRoot (`SeedWork\Domain\AggregateRoot`)

- **Role:** Root of an aggregate; single entry point for changes; records domain events.
- **Usage:** Extend with your aggregate. Implement `validate()`; the base constructor calls it, so assign (or promote) the subclass's fields before calling `parent::__construct($id, $domainEvents)`. State changes return a new instance and append events. Provide static factory methods: `create()` records the creation event, `build()` rebuilds from persisted state with no events. Annotate with `@extends AggregateRoot<YourIdType>`.
- **Not an `Entity`:** `AggregateRoot` does not extend `Entity`; both are separate bases with the same identity-based `equals()`.
- **Key methods:** `equals(AggregateRoot $other): bool`, `getDomainEvents(): array`.
- **`$id` type:** unconstrained (`@template TId`) — use any type your bounded context prefers: plain `string`, `int`, a UUID library type, or a lightweight custom value object.

### Entity (`SeedWork\Domain\Entity`)

- **Role:** Base for DDD entities. Identity over attributes; equality by ID.
- **Usage:** Extend per entity type; implement `validate()` (protected, called by the base constructor). Annotate with `@extends Entity<YourIdType>`.
- **Key methods:** `equals(Entity $other): bool`.
- **`$id` type:** unconstrained (`@template TId`) — same freedom as `AggregateRoot`.

### ValueObject (`SeedWork\Domain\ValueObject`)

- **Role:** Immutable object defined by attributes; equality by value.
- **Usage:** Extend; keep readonly and immutable. Implement `equals(ValueObject $other): bool` and `validate()` (protected, called by the base constructor via `parent::__construct()`).

### DomainEvent (`SeedWork\Domain\DomainEvent`)

- **Role:** Immutable record of something that happened (past tense, e.g. `MoneyDeposited`). Carries a string id, the aggregate id that raised it, and a timestamp; event-specific facts are readonly properties of the subclass.
- **Usage:** Extend; add your own readonly properties for domain-specific data. Use a static factory (e.g. `create()`). The parent constructor requires three arguments in order: `$id` (unique string, e.g. a UUID), `$aggregateId` (identity of the raising aggregate), and `$occurredAt` (defaults to UTC now). Both `$id` and `$aggregateId` must be non-empty strings (`\InvalidArgumentException` otherwise).
- **Key methods:** `equals(DomainEvent $other): bool` (by string id).

### Repository (`SeedWork\Domain\Repository`)

- **Role:** Collection-like interface for an aggregate root: get by id, save, delete.
- **Methods:** `save(AggregateRoot $aggregateRoot): void`, `findById(mixed $id): ?AggregateRoot`, `deleteById(mixed $id): void`.

### UnitOfWork (`SeedWork\Domain\UnitOfWork`)

- **Role:** Transaction boundary: begin, commit, rollback.
- **Methods:** `createSession(): void`, `commit(): void`, `rollback(): void`.

### Exceptions

- **DomainException** (PHP stdlib `\DomainException`): Base for domain errors. Extend to define concrete exceptions in your bounded context, one class (and file) per rule. No seedwork wrapper — consumers extend the stdlib class directly. `RegistryCommandBus` turns any `\DomainException` thrown during `handle()` into `Result::failed()` with the short class name in snake_case as the code (`InsufficientFundsException` → `insufficient_funds_exception`).

---

## Application layer

### Command (`SeedWork\Application\Command`)

- **Role:** Immutable DTO for a write use case. One class per use case.
- **Usage:** Extend; call `parent::__construct()` so validation runs at instantiation. Override the public `validate(): void` (no-op by default) and throw `ValidationErrors` from it; the command then cannot be constructed.

### CommandBus (`SeedWork\Application\CommandBus`)

- **Role:** Port to dispatch commands; one handler per command type.
- **Methods:** `dispatch(Command $command): Result`.

### CommandHandler (`SeedWork\Application\CommandHandler`)

- **Role:** Use case for a write. One handler per command.
- **Usage:** Implement `handle(Command $command): void`; narrow the command with a `@param XCommand $command` docblock (PHP forbids narrowing the parameter type). Orchestration only; no return value.

### Result (`SeedWork\Application\Result`)

- **Role:** Outcome of a command dispatch. Either ok or failed with one or more errors.
- **Factory methods:** `Result::ok(): Result`, `Result::failed(non-empty-array<ResultError>): Result`.
- **Methods:** `isOk(): bool`, `isFailed(): bool`, `errors(): array<ResultError>`.

### ResultError (`SeedWork\Application\ResultError`)

- **Role:** A single error detail within a failed result.
- **Properties:** `string $code`, `string $description`.

### Query (`SeedWork\Application\Query`)

- **Role:** Immutable DTO for a read use case. No side effects.
- **Usage:** Extend; call `parent::__construct()` so validation runs at instantiation. Override the public `validate(): void` (no-op by default) and throw `ValidationErrors` from it; the query then cannot be constructed. The query bus maps no exception to a result, so reject malformed input here rather than in the handler.

### QueryBus (`SeedWork\Application\QueryBus`)

- **Role:** Port to dispatch queries and return a result.
- **Methods:** `ask(Query $query): Maybe`.

### QueryHandler (`SeedWork\Application\QueryHandler`)

- **Role:** Use case for a read. Returns `Maybe` wrapping the result DTO.
- **Usage:** Implement `handle(Query $query): Maybe`; narrow with `@param XQuery $query`. Read-only.

### Maybe (`SeedWork\Application\Maybe`)

- **Role:** Represents an optional query result. Either a value (`just`) or nothing.
- **Factory methods:** `Maybe::just(mixed $value): Maybe` (null not allowed), `Maybe::nothing(): Maybe`.
- **Methods:** `hasValue(): bool`, `value(): mixed` (throws if nothing).

### DomainEventBusPublisher (`SeedWork\Application\DomainEventBusPublisher`)

- **Role:** Port to publish domain events from a repository decorator.
- **Methods:** `publish(array $events): void`.

### DomainEventBusSubscriber (`SeedWork\Application\DomainEventBusSubscriber`)

- **Role:** Port to register handlers in the composition root.
- **Methods:** `subscribe(string $eventType, DomainEventHandler $handler): void`.

### DomainEventBus (`SeedWork\Application\DomainEventBus`)

- **Role:** Full domain event bus contract: extends publisher and subscriber; adds lifecycle control.
- **Methods:** (inherits `publish()` and `subscribe()`) + `dispatch(): void`, `discard(): void`.

### DomainEventHandler (`SeedWork\Application\DomainEventHandler`)

- **Role:** React to one event type. Registered via `subscribe($eventType, $handler)`.
- **Usage:** Implement `handle(DomainEvent $event): void`; narrow with `@param XEvent $event`. One concern per handler; idempotent.

### IntegrationEvent (`SeedWork\Application\IntegrationEvent`)

- **Role:** Contract for events published to external systems (eventual consistency via outbox).
- **Constructor:** `(string $type, string $version, string $aggregateId, array $payload, string $correlationId, string $id = '', DateTimeImmutable $occurredAt = now UTC, ?string $causationId = null, ?array $metadata = null)`. An empty `$id` becomes `'evt-'.uniqid('', true)`.
- **Properties:** `id`, `type`, `version`, `aggregateId`, `occurredAt`, `payload`, `correlationId`, `causationId`, `metadata`.
- **Generics:** `@template TPayload of array<string, mixed> = array<string, mixed>`. Subclasses narrow
  `payload`'s shape via `@extends IntegrationEvent<array{...}>` for PHPStan; this is a static-analysis
  aid only — see `AccountOpenedIntegrationEvent` in the fixture. Runtime type stays `array<string, mixed>`.

### IntegrationEventPublisher (`SeedWork\Application\IntegrationEventPublisher`)

- **Role:** Port to publish integration events. Implemented in Infrastructure (outbox or in-memory spy).
- **Methods:** `publish(IntegrationEvent $event): void` (one event per call).

### IntegrationEventHandler (`SeedWork\Application\IntegrationEventHandler`)

- **Role:** Handler for incoming integration events (entry-point in the subscriber service).
- **Usage:** Implement `handle(IntegrationEvent $event): void`; narrow with `@param`. One handler per event type.

### BackgroundTask (`SeedWork\Application\BackgroundTask`)

- **Role:** DTO representing a background task to be scheduled for async execution.
- **Constructor:** `(string $id, string $type, array $payload, string $correlationId, ?string $causationId = null, ?array $metadata = null)` (public; no id is generated).
- **Properties:** `id`, `type`, `payload`, `correlationId`, `causationId`, `metadata`.
- **Generics:** `@template TPayload of array<string, mixed> = array<string, mixed>`. Subclasses narrow
  `payload`'s shape via `@extends BackgroundTask<array{...}>` for PHPStan; this is a static-analysis
  aid only — the runtime type stays `array<string, mixed>`.

### TaskScheduler (`SeedWork\Application\TaskScheduler`)

- **Role:** Port to schedule background tasks. Implemented in Infrastructure (outbox or in-memory spy).
- **Methods:** `schedule(BackgroundTask $task): void`.

### TaskHandler (`SeedWork\Application\TaskHandler`)

- **Role:** Handler for a specific background task type.
- **Usage:** Implement `handle(BackgroundTask $task): void`; narrow with `@param`. The worker routes tasks to handlers by `type`.

### ValidationErrorDetail / ValidationErrors (`SeedWork\Application\ValidationErrorDetail`, `SeedWork\Application\ValidationErrors`)

- **Role:** Structured validation errors thrown by `validate()` in Command/Query.
- **Shape:** `ValidationErrors` extends `\Exception` with `public readonly array $errors` (`array<ValidationErrorDetail>`); `ValidationErrorDetail` has `string $code` and `string $message`.
- Thrown before the bus runs, so it never becomes a `Result`; the entry point handles it.

---

## Infrastructure layer

### RegistryCommandBus (`SeedWork\Infrastructure\RegistryCommandBus`)

- **Role:** In-process implementation of `CommandBus`. Resolves handler by `$command::class`.
- **Usage:** `register($commandFqcn, $handler)`, then `dispatch($command)`. One handler per class; matching is on the exact class.
- **Behaviour:** `\DomainException` from `handle()` → `Result::failed([new ResultError(<snake_case short class name>, <message>)])`. Any other exception propagates. No handler registered → `\LogicException`.

### RegistryQueryBus (`SeedWork\Infrastructure\RegistryQueryBus`)

- **Role:** In-process implementation of `QueryBus`. Resolves handler by `$query::class`.
- **Usage:** `register($queryFqcn, $handler)`, then `ask($query)`. Catches nothing: a `\DomainException` from the handler reaches the caller. No handler registered → `\LogicException`.

### CommandBusBuilder (`SeedWork\Infrastructure\CommandBusBuilder`)

- **Role:** Fluent builder for composing a `CommandBus` decorator pipeline.
- **Usage:** `new CommandBusBuilder($registry)`, then chain `withTransaction($uow)`, `withDomainEventCoordination($eventBus)`, `use($closure)`, then `build()`. The first step added becomes the outermost decorator, so declare `withTransaction()` before `withDomainEventCoordination()`: domain event handlers then run inside the transaction.
- **Methods:** `registry(): RegistryCommandBus`, `withTransaction(UnitOfWork): self`, `withDomainEventCoordination(DomainEventBus): self`, `use(\Closure(CommandBus): CommandBus): self`, `build(): CommandBus`.
- Without `withDomainEventCoordination()` nothing calls `dispatch()` on the domain event bus: handlers never run and events stay buffered.

### QueryBusBuilder (`SeedWork\Infrastructure\QueryBusBuilder`)

- **Role:** Fluent builder for composing a `QueryBus` decorator pipeline.
- **Usage:** `new QueryBusBuilder($registry)`, then chain `use($closure)`, then `build()`.
- **Methods:** `registry(): RegistryQueryBus`, `use(\Closure(QueryBus): QueryBus): self`, `build(): QueryBus`.

### TransactionalCommandBus (`SeedWork\Infrastructure\TransactionalCommandBus`)

- **Role:** Decorator that wraps each command in a `UnitOfWork` (createSession → dispatch → commit or rollback).
- **Behaviour:**
  - `Result::ok()` → `commit()`. If `commit()` throws, `rollback()` then rethrow.
  - `Result::failed()` → `rollback()`; the failed `Result` is returned, not thrown. Writes made before the domain rejection are never persisted.
  - Exception → `rollback()` then rethrow.

### DomainEventCoordinatorCommandBus (`SeedWork\Infrastructure\DomainEventCoordinatorCommandBus`)

- **Role:** Decorator that coordinates the `DomainEventBus` lifecycle after each command.
  - `Result::ok()` → `eventBus->dispatch()` (run buffered handlers).
  - `Result::failed()` → `eventBus->discard()` (drop events).
  - Exception → `eventBus->discard()` then rethrow (prevent stale events leaking).
- **Usage:** Add via `CommandBusBuilder::withDomainEventCoordination($eventBus)`.

### DeferredDomainEventBus (`SeedWork\Infrastructure\DeferredDomainEventBus`)

- **Role:** Buffers domain events on `publish()`; dispatches them synchronously to subscribed handlers on `dispatch()`. Buffer is keyed by `event.id` (idempotent per-transaction).
- **Usage:** Subscribe handlers with `subscribe($eventFqcn, $handler)`. Pair with `DomainEventCoordinatorCommandBus` for automatic lifecycle management.
- **Routing:** by the event's exact class (`$event::class`); a handler subscribed to a parent class receives nothing.
- **Reentrancy guard:** `publish()`, `dispatch()`, and `discard()` each throw `\LogicException` if called while a `dispatch()` on the same instance is already in progress — e.g. a handler that saves an aggregate through a `DomainEventPublishingRepository` over this bus, or that dispatches another command reaching it, before the outer `dispatch()` returns. This protects the single shared pending buffer from being read, cleared, or repopulated mid-iteration by a nested call. Sequential (non-nested) calls are unaffected; only genuine reentrancy is rejected.
- **Scoping:** Instantiate per request/fiber, never as a container singleton, under async PHP runtimes (Swoole, OpenSwoole, RoadRunner, FrankenPHP worker mode, ReactPHP, AMPHP, native Fibers) — see "DomainEventBus Wiring" in `docs/coding-standards.md` for why.

### DomainEventPublishingRepository (`SeedWork\Infrastructure\DomainEventPublishingRepository`)

- **Role:** Repository decorator that publishes `$aggregate->getDomainEvents()` via `DomainEventBusPublisher` after each `save()`. It does not clear them: the wrapped repository must store the aggregate without its events (rebuild it with `build()`), or the next command that loads it publishes them again.
- **Usage:** Abstract — cannot be instantiated directly. Extend it and implement your domain repository interface so command handlers can be typed against the domain port:

```php
// Infrastructure layer of your bounded context
final class PublishingBankAccountRepository
    extends DomainEventPublishingRepository
    implements BankAccountRepository
{
    public function __construct(
        BankAccountRepository $repository,
        DomainEventBusPublisher $eventBus,
    ) {
        parent::__construct($repository, $eventBus);
    }
}
```

This is necessary because PHP's type system has no runtime generics: `DomainEventPublishingRepository` only implements the base `Repository` interface, so passing it where a domain-specific `BankAccountRepository` is expected would cause a `TypeError`. The typed subclass bridges the gap with three lines of code.

### IntegrationEventOutboxRecord / IntegrationEventOutboxRepository

- **Role:** Infrastructure outbox port for integration events; implement it over the same connection as the unit of work so the record is written in the command's transaction.
- **Repository methods:** `save(IntegrationEvent $event): void` (idempotent by `event->id`), `findPending(int $limit = 100): array<IntegrationEventOutboxRecord>`, `markAsPublished(string $id): void`, `markAsFailed(string $id, string $error): void`.
- **Record:** `id`, `event`, `status`, `attempts`, `createdAt`, `lastError`, `publishedAt`.
- **Status enum:** `IntegrationEventOutboxStatus` — `Pending`, `Published`, `Failed`.

### OutboxIntegrationEventPublisher (`SeedWork\Infrastructure\OutboxIntegrationEventPublisher`)

- **Role:** Implements `IntegrationEventPublisher` via the outbox (persists to `IntegrationEventOutboxRepository`).

### TaskOutboxRecord / TaskOutboxRepository

- **Role:** Infrastructure outbox port for background tasks; same transactional requirement as the integration event outbox.
- **Repository methods:** `save(BackgroundTask $task): void` (idempotent by `task->id`), `findPending(int $limit = 100): array<TaskOutboxRecord>`, `markAsDelivered(string $id): void`, `markAsFailed(string $id, string $error): void`.
- **Record:** `id`, `task`, `status`, `attempts`, `createdAt`, `lastError`, `deliveredAt`.
- **Status enum:** `TaskOutboxStatus` — `Pending`, `Delivered`, `Failed`.

### OutboxTaskScheduler (`SeedWork\Infrastructure\OutboxTaskScheduler`)

- **Role:** Implements `TaskScheduler` via the outbox (persists to `TaskOutboxRepository`).

---

## Testing (`SeedWork\Testing`)

Test doubles. Not for production wiring.

| Class | Implements | Notes |
|---|---|---|
| `InMemoryRepository` | `InMemoryRepositorySpy` (`Repository` + `all()`, `reset()`) | Non-final; extend per aggregate with `@extends InMemoryRepository<TId, TAggregate>`. Stores the aggregate as saved, events included, so behind a `DomainEventPublishingRepository` the next load re-publishes them; the example writes its own repository that stores the `build()` form. |
| `DeferredDomainEventBusSpy` | `DomainEventBusSpy` (`DomainEventBus` + `pending()`, `reset()`) | A `DeferredDomainEventBus` whose buffer can be inspected; `reset()` clears it without the reentrancy guard. |
| `InMemoryIntegrationEventPublisher` | `IntegrationEventPublisherSpy` (`published()`, `reset()`) | Captures events; delivers nothing. |
| `InMemoryTaskScheduler` | `TaskSchedulerSpy` (`scheduled()`, `register($type, $handler)`, `executeScheduled()`, `reset()`) | `executeScheduled()` runs the buffered tasks through the handlers registered by `type` (tasks with no handler are dropped); `reset()` keeps registrations. |
| `InMemoryIntegrationEventOutboxRepository` | `IntegrationEventOutboxRepositorySpy` (`all()`, `reset()`) | In-memory outbox for `OutboxIntegrationEventPublisher`. |
| `InMemoryTaskOutboxRepository` | `TaskOutboxRepositorySpy` (`all()`, `reset()`) | In-memory outbox for `OutboxTaskScheduler`. |

---

## Composition example

```php
// Composition root (e.g. a service container or bootstrap file)
// One instance of this graph per request: the event buffer and the transaction are its state.
$repository    = new InMemoryBankAccountRepository($unitOfWork);   // implements BankAccountRepository
$domainBus     = new DeferredDomainEventBus();
$domainBus->subscribe(
    AccountOpened::class,
    new AccountOpenedDomainEventHandler($integrationPublisher, $taskScheduler, $requestContext),
);

// Typed decorator: satisfies BankAccountRepository while adding event publishing
$publishingRepository = new PublishingBankAccountRepository($repository, $domainBus);

$registry = new RegistryCommandBus();
$registry->register(OpenAccountCommand::class,  new OpenAccountCommandHandler($publishingRepository));
$registry->register(DepositMoneyCommand::class, new DepositMoneyCommandHandler($publishingRepository));

$commandBus = (new CommandBusBuilder($registry))
    ->withTransaction($unitOfWork)
    ->withDomainEventCoordination($domainBus)
    ->build();

// Entry point (controller, CLI, etc.)
$result = $commandBus->dispatch(new DepositMoneyCommand($accountId, 100, 'USD'));
if ($result->isFailed()) {
    // handle domain rejection: $result->errors()
}
```

The full, tested version is `docs/examples/BankAccount/CompositionRoot.php`.
