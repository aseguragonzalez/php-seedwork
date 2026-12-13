<?php

declare(strict_types=1);

namespace Examples\BankAccount\Application\SendWelcomeEmail;

use SeedWork\Application\BackgroundTask;
use SeedWork\Application\TaskHandler;

/**
 * Runs in the worker, after the command's transaction committed. Delivery is at-least-once, so a
 * real handler is idempotent by task id.
 */
final readonly class SendWelcomeEmailTaskHandler implements TaskHandler
{
    /**
     * @param SendWelcomeEmailTask $task
     */
    public function handle(BackgroundTask $task): void
    {
        // Send the email for $task->payload['accountId'].
    }
}
