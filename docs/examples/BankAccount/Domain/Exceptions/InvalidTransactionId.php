<?php

declare(strict_types=1);

namespace Examples\BankAccount\Domain\Exceptions;

final class InvalidTransactionId extends \DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Transaction id '{$value}' must start with \"txn-\".");
    }
}
