<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class TransactionAlreadyProcessedException extends RuntimeException
{
    public function __construct(string $txHash)
    {
        parent::__construct("Transaction $txHash already processed");
    }
}
