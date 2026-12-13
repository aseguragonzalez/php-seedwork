<?php

declare(strict_types=1);

namespace Examples\BankAccount\Infrastructure;

use SeedWork\Domain\UnitOfWork;

/**
 * Stand-in for a database transaction, so the example runs the full documented command bus stack.
 *
 * A real unit of work wraps the driver's transaction (e.g. a DBAL connection's beginTransaction /
 * commit / rollBack), and its repositories and outbox writers write through that connection; that
 * part depends on each project's database and driver.
 *
 * Writes enlisted while a session is open are applied on commit() and dropped on rollback(). Outside
 * a session (e.g. a handler test without the bus) they apply immediately. The session is state of this
 * instance, so the instance belongs to one request: createSession() while one is open throws instead
 * of silently mixing the staged writes of two commands.
 */
final class InMemoryUnitOfWork implements UnitOfWork
{
    /** @var null|list<\Closure(): void> */
    private ?array $staged = null;

    public function createSession(): void
    {
        if (null !== $this->staged) {
            throw new \LogicException('A session is already open on this unit of work.');
        }
        $this->staged = [];
    }

    /**
     * @param \Closure(): void $write
     */
    public function enlist(\Closure $write): void
    {
        if (null === $this->staged) {
            $write();

            return;
        }
        $this->staged[] = $write;
    }

    public function commit(): void
    {
        $writes = $this->staged ?? [];
        $this->staged = null;
        foreach ($writes as $write) {
            $write();
        }
    }

    public function rollback(): void
    {
        $this->staged = null;
    }
}
