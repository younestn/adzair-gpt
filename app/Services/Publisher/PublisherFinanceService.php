<?php

namespace App\Services\Publisher;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublisherFinanceService
{
    public function wallet(User $publisher): Wallet
    {
        return Wallet::query()->firstOrCreate(
            ['user_id' => $publisher->id],
            ['currency' => config('platform.default_currency', 'USD')]
        );
    }

    public function requestWithdrawal(User $publisher, array $data): Withdrawal
    {
        return DB::transaction(function () use ($publisher, $data) {
            $wallet = $this->wallet($publisher);

            $transaction = Transaction::query()->create([
                'user_id' => $publisher->id,
                'wallet_id' => $wallet->id,
                'type' => 'withdrawal',
                'reference' => 'WDR-' . Str::upper(Str::random(12)),
                'amount' => $data['amount'],
                'fee' => 0,
                'currency' => $wallet->currency,
                'status' => 'pending',
                'meta' => [
                    'gateway' => $data['gateway'],
                    'account_label' => $data['account_label'],
                ],
            ]);

            return Withdrawal::query()->create([
                'user_id' => $publisher->id,
                'transaction_id' => $transaction->id,
                'gateway' => $data['gateway'],
                'payout_details' => [
                    'account_label' => $data['account_label'],
                    'account_number' => $data['account_number'],
                ],
            ]);
        });
    }
}
