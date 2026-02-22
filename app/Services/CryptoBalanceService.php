<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\NotEnoughBalanceException;
use App\Exceptions\TransactionAlreadyProcessedException;
use App\Models\Balance;
use App\Models\CryptoTransaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

final class CryptoBalanceService
{
    public function confirmDeposit(
        string $txHash,
        string $address,
        string $currency,
        string $chain,
        string $amount
    ): CryptoTransaction {
        return DB::transaction(function () use ($txHash, $address, $currency, $chain, $amount) {
            if (CryptoTransaction::where('tx_hash', $txHash)->exists()) {
                throw new TransactionAlreadyProcessedException($txHash);
            }

            $wallet = Wallet::where('address', $address)
                ->where('chain', $chain)
                ->lockForUpdate()
                ->firstOrFail();

            $balance = Balance::firstOrCreate(
                ['wallets_id' => $wallet->id, 'currency' => $currency],
                ['balance' => 0]
            );

            $balance->balance = bcadd((string) $balance->balance, $amount, 18);
            $balance->save();

            return CryptoTransaction::create([
                'wallets_id' => $wallet->id,
                'currency' => $currency,
                'type' => CryptoTransaction::TYPE_DEPOSIT,
                'amount' => $amount,
                'tx_hash' => $txHash,
                'status' => CryptoTransaction::STATUS_CONFIRMED,
                'confirmed_at' => now(),
            ]);
        });
    }

    public function withdraw(int $walletId, string $currency, string $amount): CryptoTransaction
    {
        return DB::transaction(function () use ($walletId, $currency, $amount) {
            $balance = Balance::where('wallets_id', $walletId)
                ->where('currency', $currency)
                ->lockForUpdate()
                ->first();

            $currentBalance = $balance?->balance ?? '0';

            if (bccomp($currentBalance, $amount, 18) < 0) {
                throw new NotEnoughBalanceException($currency, $amount, $currentBalance);
            }

            $balance->balance = bcsub($currentBalance, $amount, 18);
            $balance->save();

            return CryptoTransaction::create([
                'wallets_id' => $walletId,
                'currency' => $currency,
                'type' => CryptoTransaction::TYPE_WITHDRAWAL,
                'amount' => $amount,
                'status' => CryptoTransaction::STATUS_PENDING,
            ]);
        });
    }

    public function getBalance(int $walletId, string $currency): string
    {
        $balance = Balance::where('wallets_id', $walletId)
            ->where('currency', $currency)
            ->first();

        return $balance?->balance ?? '0';
    }

    public function getWalletById(int $walletId): Wallet
    {
        return Wallet::findOrFail($walletId);
    }

    public function getWalletByAddress(string $address, string $chain): ?Wallet
    {
        return Wallet::where('address', $address)
            ->where('chain', $chain)
            ->first();
    }
}
