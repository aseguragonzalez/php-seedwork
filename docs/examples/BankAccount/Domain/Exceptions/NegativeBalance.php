<?php

declare(strict_types=1);

namespace Examples\BankAccount\Domain\Exceptions;

final class NegativeBalance extends \DomainException
{
    public function __construct(int $amount)
    {
        parent::__construct("Balance cannot be negative, got {$amount}.");
    }
}
