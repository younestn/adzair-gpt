<?php

namespace App\Services\Advertiser;

use App\Models\Deposit;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    public function getOrCreateWallet(User $advertiser): Wallet
    {
        return Wallet::query()->firstOrCreate(
            ['user_id' => $advertiser->id],
            ['currency' => config('platform.default_currency', 'USD')]
        );
    }

    public function requestDeposit(User $advertiser, array $data): Deposit
    {
        return DB::transaction(function () use ($advertiser, $data) {
            $wallet = $this->getOrCreateWallet($advertiser);

            $transaction = Transaction::query()->create([
                'user_id' => $advertiser->id,
                'wallet_id' => $wallet->id,
                'type' => 'deposit',
                'reference' => 'DEP-' . Str::upper(Str::random(12)),
                'amount' => $data['amount'],
                'fee' => $data['fee'] ?? 0,
                'currency' => $wallet->currency,
                'status' => 'pending',
                'meta' => [
                    'gateway' => $data['gateway'],
                    'notes' => $data['notes'] ?? null,
                ],
            ]);

            return Deposit::query()->create([
                'user_id' => $advertiser->id,
                'transaction_id' => $transaction->id,
                'gateway' => $data['gateway'],
                'gateway_reference' => $data['gateway_reference'] ?? null,
                'proof_path' => $data['proof_path'] ?? null,
            ]);
        });
    }
}
