<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Balance extends Model
{
    protected $table = 'balances';

    protected $fillable = [
        'wallets_id',
        'currency',
        'balance',
    ];

    protected $casts = [
        'balance' => 'decimal:18',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'wallets_id');
    }
}
