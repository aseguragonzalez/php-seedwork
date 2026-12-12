<?php

declare(strict_types=1);

namespace Examples\BankAccount\Tests;

use Examples\BankAccount\Application\AccountOpened\AccountOpenedIntegrationEvent;
use Examples\BankAccount\Application\DepositMoney\DepositMoneyCommand;
use Examples\BankAccount\Application\GetBankAccountStatus\BankAccountStatusResult;
use Examples\BankAccount\Application\GetBankAccountStatus\GetBankAccountStatusQuery;
use Examples\BankAccount\Application\OpenAccount\OpenAccountCommand;
use Examples\BankAccount\Application\RequestContext;
use Examples\BankAccount\Application\SendWelcomeEmail\SendWelcomeEmailTask;
use Examples\BankAccount\Application\TransferMoney\TransferMoneyCommand;
use Examples\BankAccount\Application\WithdrawMoney\WithdrawMoneyCommand;
use Examples\BankAccount\CompositionRoot;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class CompositionRootTest extends TestCase
{
    public function testOpeningAnAccountPublishesTheIntegrationEventAndSchedulesTheTask(): void
    {
        $root = new CompositionRoot(new RequestContext('corr-1'));

        $result = $root->commandBus()->dispatch(new OpenAccountCommand('EUR'));

        $this->assertTrue($result->isOk());
        $published = $root->integrationEventPublisher()->published();
        $this->assertCount(1, $published);
        $event = $published[0];
        $this->assertInstanceOf(AccountOpenedIntegrationEvent::class, $event);
        $this->assertSame('corr-1', $event->correlationId);
        $this->assertSame('1', $event->version);
        $this->assertSame('EUR', $event->payload['currency']);

        $scheduled = $root->taskScheduler()->scheduled();
        $this->assertCount(1, $scheduled);
        $this->assertSame(SendWelcomeEmailTask::TYPE, $scheduled[0]->type);
        $this->assertSame('corr-1', $scheduled[0]->correlationId);
        $this->assertSame($event->causationId, $scheduled[0]->causationId);
    }

    public function testLaterCommandsDoNotPublishTheAccountOpenedEventAgain(): void
    {
        $root = new CompositionRoot(new RequestContext('corr-1'));
        $root->commandBus()->dispatch(new OpenAccountCommand('EUR'));
        $accountId = $root->integrationEventPublisher()->published()[0]->aggregateId;

        $result = $root->commandBus()->dispatch(new DepositMoneyCommand($accountId, 10, 'EUR'));

        $this->assertTrue($result->isOk());
        $this->assertCount(1, $root->integrationEventPublisher()->published());
    }

    public function testARejectedCommandLeavesNoWrites(): void
    {
        $root = new CompositionRoot(new RequestContext('corr-1'));
        $root->commandBus()->dispatch(new OpenAccountCommand('EUR'));
        $root->commandBus()->dispatch(new OpenAccountCommand('USD'));
        [$from, $to] = array_map(
            fn ($event) => $event->aggregateId,
            $root->integrationEventPublisher()->published()
        );
        $root->commandBus()->dispatch(new DepositMoneyCommand($from, 10, 'EUR'));

        // The source is debited, then crediting the destination fails: the rollback drops both writes.
        $result = $root->commandBus()->dispatch(new TransferMoneyCommand($from, $to, 5, 'EUR'));

        $this->assertTrue($result->isFailed());
        $this->assertSame('currency_mismatch_exception', $result->errors()[0]->code);
        $status = $root->queryBus()->ask(new GetBankAccountStatusQuery($from))->value();
        $this->assertInstanceOf(BankAccountStatusResult::class, $status);
        $this->assertSame(10, $status->balance->amount);
    }

    public function testADomainRuleViolationBecomesAFailedResult(): void
    {
        $root = new CompositionRoot(new RequestContext('corr-1'));
        $root->commandBus()->dispatch(new OpenAccountCommand('EUR'));
        $accountId = $root->integrationEventPublisher()->published()[0]->aggregateId;

        $result = $root->commandBus()->dispatch(new WithdrawMoneyCommand($accountId, 1, 'EUR'));

        $this->assertTrue($result->isFailed());
        $this->assertSame('insufficient_funds_exception', $result->errors()[0]->code);
    }
}
