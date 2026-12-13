# SeedWork Documentation

This package provides DDD and Hexagonal (Clean) Architecture building blocks for
PHP applications.

## Contents

- [Getting started](getting-started.md) — The smallest end-to-end walkthrough.
- [Architecture](architecture.md) — Standard service anatomy, outbox pattern, Unit
  of Work, idempotency, retry/DLQ, and observability (correlationId/causationId).
- [Best practices](best-practices.md) — DDD/hexagonal layer rules, component
  responsibilities, operation flow diagrams, and a decision guide for Domain Events
  vs Integration Events vs Background Tasks.
- [Component reference](component-reference.md) — Every interface, base class, and
  infrastructure component.
- [Coding standards](coding-standards.md) — Conventions aligned with the package
  and DDD/Clean Architecture, with do/don't guidelines.

## Complete code examples

A full working example that uses all SeedWork building blocks lives in:

- **[examples/BankAccount/](examples/BankAccount/)** — Domain
  (aggregate root, entity, value objects, events, one exception per rule, repository
  interface), application (commands, a query, their handlers, a domain event handler,
  an integration event, a background task, the request context), infrastructure
  (in-memory repository and unit of work), and `CompositionRoot.php`. Use it as a
  reference when building your own bounded context.

## Quick links

- [Domain layer](component-reference.md#domain-layer) — Entities, Value Objects,
  Aggregates, Events, Repositories.
- [Application layer](component-reference.md#application-layer) — Commands,
  Queries, Buses, Event handling.
- [Infrastructure](component-reference.md#infrastructure-layer) — Registry
  buses, transactions, deferred events, outbox.
