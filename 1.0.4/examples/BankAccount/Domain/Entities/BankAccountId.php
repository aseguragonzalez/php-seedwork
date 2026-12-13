<?php

declare(strict_types=1);

namespace Examples\BankAccount\Domain\Entities;

use Examples\BankAccount\Domain\Exceptions\InvalidBankAccountId;

final readonly class BankAccountId
{
    private function __construct(public string $value)
    {
        if (!preg_match('/^acc-[a-z0-9.-]+$/', $this->value)) {
            throw new InvalidBankAccountId($this->value);
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public static function create(): self
    {
        return new self(value: 'acc-'.uniqid('', true));
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }
}
