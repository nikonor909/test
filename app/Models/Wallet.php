<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wallet extends Model
{
    protected $table = 'wallets';

    protected $fillable = [
        'user_id',
        'chain',
        'address',
    ];

    public function balances(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Balance::class, 'wallets_id');
    }

    public function transactions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(CryptoTransaction::class, 'wallets_id');
    }

    public function getBalance(string $currency): Balance
    {
        return $this->balances()->firstOrCreate(
            ['currency' => $currency],
            ['balance' => 0]
        );
    }
}
