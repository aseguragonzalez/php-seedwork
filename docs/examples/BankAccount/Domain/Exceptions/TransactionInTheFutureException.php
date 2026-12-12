<?php

declare(strict_types=1);

namespace Examples\BankAccount\Domain\Exceptions;

final class TransactionInTheFutureException extends \DomainException
{
    public function __construct(\DateTimeImmutable $createdAt)
    {
        parent::__construct("Transaction date {$createdAt->format(\DATE_ATOM)} is in the future.");
    }
}
