<?php

declare(strict_types=1);

namespace Examples\BankAccount\Domain\Exceptions;

use Examples\BankAccount\Domain\ValueObjects\Currency;

final class CurrencyMismatch extends \DomainException
{
    public function __construct(Currency $account, Currency $operation)
    {
        parent::__construct("Currency mismatch: account uses {$account->value}, operation uses {$operation->value}.");
    }
}
