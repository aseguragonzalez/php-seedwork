<?php

declare(strict_types=1);

namespace Examples\BankAccount\Application\SendWelcomeEmail;

use Examples\BankAccount\Domain\Events\AccountOpened;
use SeedWork\Application\BackgroundTask;

/**
 * Background task scheduled when an account is opened. Imperative name; the type is namespaced by
 * bounded context and routes the task to {@see SendWelcomeEmailTaskHandler}.
 *
 * @extends BackgroundTask<array{accountId: string}>
 */
final readonly class SendWelcomeEmailTask extends BackgroundTask
{
    public const string TYPE = 'banking.send-welcome-email';

    public static function fromDomainEvent(AccountOpened $event, string $correlationId): self
    {
        return new self(
            id: 'task-'.bin2hex(random_bytes(16)),
            type: self::TYPE,
            payload: ['accountId' => $event->accountId->value],
            correlationId: $correlationId,
            causationId: $event->id,
        );
    }
}
