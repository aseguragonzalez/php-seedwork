<?php

declare(strict_types=1);

namespace Examples\BankAccount\Application\GetBankAccountStatus;

use Examples\BankAccount\Domain\Entities\BankAccountId;
use Examples\BankAccount\Domain\Exceptions\InvalidBankAccountIdException;
use SeedWork\Application\Query;
use SeedWork\Application\ValidationErrorDetail;
use SeedWork\Application\ValidationErrors;

final readonly class GetBankAccountStatusQuery extends Query
{
    public function __construct(
        public string $accountId
    ) {
        parent::__construct();
    }

    public function validate(): void
    {
        $errors = [];
        if (empty($this->accountId)) {
            $errors[] = new ValidationErrorDetail('account_id_required', 'Account ID is required.');
        } else {
            // The query bus maps no exception to a result, so a malformed id is rejected here
            // instead of surfacing as a DomainException from the handler.
            try {
                BankAccountId::fromString($this->accountId);
            } catch (InvalidBankAccountIdException) {
                $errors[] = new ValidationErrorDetail('account_id_invalid', 'Account ID is not valid.');
            }
        }
        if (count($errors) > 0) {
            throw new ValidationErrors($errors);
        }
    }
}
