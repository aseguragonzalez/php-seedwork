<?php

declare(strict_types=1);

namespace Examples\BankAccount\Application;

/**
 * Request-scoped execution context: the correlation id the entry point received or generated.
 *
 * Neither Command nor DomainEvent carries it; the domain event handlers that build integration
 * events and background tasks read it from here. One instance per request (see CompositionRoot).
 */
final readonly class RequestContext
{
    public function __construct(public string $correlationId)
    {
        if ('' === $correlationId) {
            throw new \InvalidArgumentException('Correlation id must not be empty.');
        }
    }
}
