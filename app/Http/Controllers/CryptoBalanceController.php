<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ConfirmDepositRequest;
use App\Http\Requests\WithdrawRequest;
use App\Services\CryptoBalanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CryptoBalanceController
{
    public function __construct(
        private readonly CryptoBalanceService $balanceService
    ) {}

    public function getBalance(Request $request): JsonResponse
    {
        $walletId = $request->user()->wallets()->firstOrFail()->id;
        $currency = $request->query('currency', 'USDT');

        $balance = $this->balanceService->getBalance($walletId, $currency);

        return response()->json([
            'wallet_id' => $walletId,
            'currency' => $currency,
            'balance' => $balance,
        ]);
    }

    public function confirmDeposit(ConfirmDepositRequest $request): JsonResponse
    {
        $tx = $this->balanceService->confirmDeposit(
            txHash: $request->validated('tx_hash'),
            address: $request->validated('address'),
            currency: $request->validated('currency'),
            chain: $request->validated('chain'),
            amount: $request->validated('amount'),
        );

        return response()->json([
            'id' => $tx->id,
            'status' => $tx->status,
            'balance' => $this->balanceService->getBalance($tx->wallets_id, $tx->currency),
        ], 201);
    }

    public function withdraw(WithdrawRequest $request): JsonResponse
    {
        $walletId = $request->user()->wallets()->firstOrFail()->id;
        $currency = $request->validated('currency');
        $amount = $request->validated('amount');

        $tx = $this->balanceService->withdraw($walletId, $currency, $amount);

        return response()->json([
            'id' => $tx->id,
            'status' => $tx->status,
            'balance' => $this->balanceService->getBalance($walletId, $currency),
        ]);
    }
}
