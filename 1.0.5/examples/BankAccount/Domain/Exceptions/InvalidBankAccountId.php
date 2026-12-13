<?php

declare(strict_types=1);

namespace Examples\BankAccount\Domain\Exceptions;

final class InvalidBankAccountId extends \DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Bank account id '{$value}' must start with \"acc-\".");
    }
}
