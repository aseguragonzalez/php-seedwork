<?php

declare(strict_types=1);

namespace Examples\BankAccount;

use Examples\BankAccount\Application\AccountOpened\AccountOpenedDomainEventHandler;
use Examples\BankAccount\Application\DepositMoney\DepositMoneyCommand;
use Examples\BankAccount\Application\DepositMoney\DepositMoneyCommandHandler;
use Examples\BankAccount\Application\GetBankAccountStatus\GetBankAccountStatusQuery;
use Examples\BankAccount\Application\GetBankAccountStatus\GetBankAccountStatusQueryHandler;
use Examples\BankAccount\Application\OpenAccount\OpenAccountCommand;
use Examples\BankAccount\Application\OpenAccount\OpenAccountCommandHandler;
use Examples\BankAccount\Application\RequestContext;
use Examples\BankAccount\Application\SendWelcomeEmail\SendWelcomeEmailTask;
use Examples\BankAccount\Application\SendWelcomeEmail\SendWelcomeEmailTaskHandler;
use Examples\BankAccount\Application\TransferMoney\TransferMoneyCommand;
use Examples\BankAccount\Application\TransferMoney\TransferMoneyCommandHandler;
use Examples\BankAccount\Application\WithdrawMoney\WithdrawMoneyCommand;
use Examples\BankAccount\Application\WithdrawMoney\WithdrawMoneyCommandHandler;
use Examples\BankAccount\Domain\Events\AccountOpened;
use Examples\BankAccount\Infrastructure\InMemoryUnitOfWork;
use Examples\BankAccount\Infrastructure\Repositories\InMemoryBankAccountRepository;
use Examples\BankAccount\Infrastructure\Repositories\PublishingBankAccountRepository;
use SeedWork\Application\CommandBus;
use SeedWork\Application\QueryBus;
use SeedWork\Infrastructure\CommandBusBuilder;
use SeedWork\Infrastructure\DeferredDomainEventBus;
use SeedWork\Infrastructure\QueryBusBuilder;
use SeedWork\Infrastructure\RegistryCommandBus;
use SeedWork\Infrastructure\RegistryQueryBus;
use SeedWork\Testing\InMemoryIntegrationEventPublisher;
use SeedWork\Testing\InMemoryTaskScheduler;
use SeedWork\Testing\IntegrationEventPublisherSpy;
use SeedWork\Testing\TaskSchedulerSpy;

/**
 * Composition root of the BankAccount example: the one class that imports every layer, so it
 * lives outside them.
 *
 * Build one instance per request. The domain event buffer (DeferredDomainEventBus), the unit of
 * work's session and the RequestContext are state of the objects created here, so sharing an
 * instance across requests (e.g. a container singleton in a long-running worker) would mix them.
 * In this example the in-memory repository, and with it the stored accounts, also lives here; a real
 * repository reads the database shared by all requests.
 *
 * The in-memory publisher and scheduler stand in for OutboxIntegrationEventPublisher and
 * OutboxTaskScheduler, whose outbox repositories write through the unit of work's connection.
 */
final class CompositionRoot
{
    private CommandBus $commandBus;
    private QueryBus $queryBus;
    private InMemoryIntegrationEventPublisher $integrationEventPublisher;
    private InMemoryTaskScheduler $taskScheduler;

    public function __construct(RequestContext $requestContext)
    {
        $this->integrationEventPublisher = new InMemoryIntegrationEventPublisher();
        $this->taskScheduler = new InMemoryTaskScheduler();
        $this->taskScheduler->register(SendWelcomeEmailTask::TYPE, new SendWelcomeEmailTaskHandler());

        $unitOfWork = new InMemoryUnitOfWork();
        $repository = new InMemoryBankAccountRepository($unitOfWork);

        $domainEventBus = new DeferredDomainEventBus();
        $domainEventBus->subscribe(
            AccountOpened::class,
            new AccountOpenedDomainEventHandler($this->integrationEventPublisher, $this->taskScheduler, $requestContext)
        );
        $publishingRepository = new PublishingBankAccountRepository($repository, $domainEventBus);

        $commandRegistry = new RegistryCommandBus();
        $commandRegistry->register(OpenAccountCommand::class, new OpenAccountCommandHandler($publishingRepository));
        $commandRegistry->register(DepositMoneyCommand::class, new DepositMoneyCommandHandler($publishingRepository));
        $commandRegistry->register(WithdrawMoneyCommand::class, new WithdrawMoneyCommandHandler($publishingRepository));
        $commandRegistry->register(TransferMoneyCommand::class, new TransferMoneyCommandHandler($publishingRepository));

        // The first step declared is the outermost: the transaction wraps the coordination step, so
        // domain event handlers (and the outbox writes they make) run before the commit.
        $this->commandBus = (new CommandBusBuilder($commandRegistry))
            ->withTransaction($unitOfWork)
            ->withDomainEventCoordination($domainEventBus)
            ->build()
        ;

        $queryRegistry = new RegistryQueryBus();
        $queryRegistry->register(GetBankAccountStatusQuery::class, new GetBankAccountStatusQueryHandler($repository));
        $this->queryBus = (new QueryBusBuilder($queryRegistry))->build();
    }

    public function commandBus(): CommandBus
    {
        return $this->commandBus;
    }

    public function queryBus(): QueryBus
    {
        return $this->queryBus;
    }

    public function integrationEventPublisher(): IntegrationEventPublisherSpy
    {
        return $this->integrationEventPublisher;
    }

    public function taskScheduler(): TaskSchedulerSpy
    {
        return $this->taskScheduler;
    }
}
