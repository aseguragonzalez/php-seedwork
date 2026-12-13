<?php

declare(strict_types=1);

namespace Examples\BankAccount\Tests;

use Examples\BankAccount\Infrastructure\InMemoryUnitOfWork;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class InMemoryUnitOfWorkTest extends TestCase
{
    public function testWritesApplyOnCommit(): void
    {
        $unitOfWork = new InMemoryUnitOfWork();
        $applied = new \ArrayObject();

        $unitOfWork->createSession();
        $unitOfWork->enlist(function () use ($applied): void {
            $applied->append(true);
        });
        $this->assertCount(0, $applied);
        $unitOfWork->commit();

        $this->assertCount(1, $applied);
    }

    public function testRollbackDropsWrites(): void
    {
        $unitOfWork = new InMemoryUnitOfWork();
        $applied = new \ArrayObject();

        $unitOfWork->createSession();
        $unitOfWork->enlist(function () use ($applied): void {
            $applied->append(true);
        });
        $unitOfWork->rollback();
        $unitOfWork->commit();

        $this->assertCount(0, $applied);
    }

    public function testWritesOutsideASessionApplyImmediately(): void
    {
        $unitOfWork = new InMemoryUnitOfWork();
        $applied = new \ArrayObject();

        $unitOfWork->enlist(function () use ($applied): void {
            $applied->append(true);
        });

        $this->assertCount(1, $applied);
    }

    public function testOpeningASecondSessionThrows(): void
    {
        $unitOfWork = new InMemoryUnitOfWork();
        $unitOfWork->createSession();

        $this->expectException(\LogicException::class);
        $unitOfWork->createSession();
    }
}
