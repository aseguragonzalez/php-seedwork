<?php

declare(strict_types=1);

namespace Examples\BankAccount\Domain\Exceptions;

final class InvalidAmountException extends \DomainException
{
    public function __construct(int $amount)
    {
        parent::__construct("Amount must be greater than 0, got {$amount}.");
    }
}
