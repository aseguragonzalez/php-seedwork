<?php

declare(strict_types=1);

namespace Examples\BankAccount\Application\AccountOpened;

use Examples\BankAccount\Domain\Events\AccountOpened;
use SeedWork\Application\IntegrationEvent;

/**
 * Notifies other bounded contexts that a new bank account was opened.
 *
 * Specializes {@see IntegrationEvent}'s payload template so consumers get a typed
 * shape instead of `array<string, mixed>` when reading `$payload`.
 *
 * @extends IntegrationEvent<array{accountId: string, currency: string}>
 */
final readonly class AccountOpenedIntegrationEvent extends IntegrationEvent
{
    public const string TYPE = 'banking.bank_account.account_opened';
    public const string VERSION = '1';

    /**
     * @param array{accountId: string, currency: string} $payload
     */
    private function __construct(
        string $aggregateId,
        array $payload,
        string $correlationId,
        string $causationId,
        \DateTimeImmutable $occurredAt,
    ) {
        parent::__construct(
            type: self::TYPE,
            version: self::VERSION,
            aggregateId: $aggregateId,
            payload: $payload,
            correlationId: $correlationId,
            occurredAt: $occurredAt,
            causationId: $causationId,
        );
    }

    /**
     * The domain event is the cause: its id is the causation id and its occurredAt is reused.
     */
    public static function fromDomainEvent(AccountOpened $event, string $correlationId): self
    {
        return new self(
            aggregateId: $event->aggregateId,
            payload: [
                'accountId' => $event->accountId->value,
                'currency' => $event->initialBalance->currency->value,
            ],
            correlationId: $correlationId,
            causationId: $event->id,
            occurredAt: $event->occurredAt,
        );
    }
}
