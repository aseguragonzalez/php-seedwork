<?php

declare(strict_types=1);

namespace Examples\BankAccount\Infrastructure\Repositories;

use Examples\BankAccount\Domain\Entities\BankAccount;
use Examples\BankAccount\Domain\Repositories\BankAccountRepository;
use Examples\BankAccount\Infrastructure\InMemoryUnitOfWork;
use SeedWork\Domain\AggregateRoot;

/**
 * In-memory implementation of the BankAccountRepository port.
 *
 * Writes go through the unit of work, so they are applied on commit and dropped on rollback.
 */
final class InMemoryBankAccountRepository implements BankAccountRepository
{
    /** @var array<string, BankAccount> */
    private array $accounts = [];

    public function __construct(
        private readonly InMemoryUnitOfWork $unitOfWork = new InMemoryUnitOfWork(),
    ) {}

    /**
     * @param BankAccount $aggregateRoot
     */
    public function save(AggregateRoot $aggregateRoot): void
    {
        // Stored without its domain events (build() records none), so the next command that loads
        // the account doesn't publish them again.
        $stored = BankAccount::build(
            $aggregateRoot->id,
            $aggregateRoot->getBalance(),
            $aggregateRoot->getTransactions(),
        );
        $this->unitOfWork->enlist(function () use ($stored): void {
            $this->accounts[(string) $stored->id] = $stored;
        });
    }

    /**
     * @return null|BankAccount
     */
    public function findById(mixed $id): ?AggregateRoot
    {
        return $this->accounts[(string) $id] ?? null;
    }

    public function deleteById(mixed $id): void
    {
        $this->unitOfWork->enlist(function () use ($id): void {
            unset($this->accounts[(string) $id]);
        });
    }

    /**
     * Returns all stored aggregates (fixture only; not on the domain port).
     *
     * @return list<BankAccount>
     */
    public function findAll(): array
    {
        return array_values($this->accounts);
    }
}
