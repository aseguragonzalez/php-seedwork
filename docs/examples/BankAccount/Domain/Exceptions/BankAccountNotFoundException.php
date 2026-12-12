<?php

declare(strict_types=1);

namespace Examples\BankAccount\Domain\Exceptions;

use Examples\BankAccount\Domain\Entities\BankAccountId;

final class BankAccountNotFoundException extends \DomainException
{
    public function __construct(BankAccountId $accountId)
    {
        parent::__construct("Bank account '{$accountId->value}' was not found.");
    }
}
