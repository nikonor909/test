<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class NotEnoughBalanceException extends RuntimeException
{
    public function __construct(
        string $currency,
        string $requested,
        string $available
    ) {
        parent::__construct(
            "Not enough {$currency} balance. Requested: $requested, Available: $available"
        );
    }
}
