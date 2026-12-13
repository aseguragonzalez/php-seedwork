<?php

declare(strict_types=1);

namespace Examples\BankAccount\Application\AccountOpened;

use Examples\BankAccount\Application\RequestContext;
use Examples\BankAccount\Application\SendWelcomeEmail\SendWelcomeEmailTask;
use Examples\BankAccount\Domain\Events\AccountOpened;
use SeedWork\Application\IntegrationEventPublisher;
use SeedWork\Application\TaskScheduler;
use SeedWork\Domain\DomainEvent;

/**
 * Runs inside the command's transaction (before commit): both writes go to the outbox.
 */
final readonly class AccountOpenedDomainEventHandler implements AccountOpenedEventHandler
{
    public function __construct(
        private IntegrationEventPublisher $publisher,
        private TaskScheduler $taskScheduler,
        private RequestContext $requestContext,
    ) {}

    /**
     * @param AccountOpened $event
     */
    public function handle(DomainEvent $event): void
    {
        $correlationId = $this->requestContext->correlationId;
        $this->publisher->publish(AccountOpenedIntegrationEvent::fromDomainEvent($event, $correlationId));
        $this->taskScheduler->schedule(SendWelcomeEmailTask::fromDomainEvent($event, $correlationId));
    }
}
