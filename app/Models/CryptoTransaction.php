<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CryptoTransaction extends Model
{
    protected $table = 'crypto_transactions';

    public const string TYPE_DEPOSIT = 'deposit';
    public const string TYPE_WITHDRAWAL = 'withdrawal';

    public const string STATUS_PENDING = 'pending';
    public const string STATUS_CONFIRMED = 'confirmed';
    public const string STATUS_FAILED = 'failed';

    protected $fillable = [
        'wallets_id',
        'currency',
        'type',
        'amount',
        'tx_hash',
        'status',
        'confirmed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:18',
        'confirmed_at' => 'datetime',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'wallets_id');
    }

    public function confirm(): void
    {
        $this->status = self::STATUS_CONFIRMED;
        $this->confirmed_at = now();
        $this->save();
    }

    public function fail(): void
    {
        $this->status = self::STATUS_FAILED;
        $this->save();
    }
}
