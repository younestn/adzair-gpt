<?php

namespace App\Services\Payments;

use App\DTOs\Payments\CheckoutSessionData;
use App\Models\Deposit;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Repositories\Payments\DepositPaymentRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DepositPaymentService
{
    public function __construct(
        private readonly PaymentGatewayManager $gatewayManager,
        private readonly DepositPaymentRepository $depositRepository,
    ) {
    }

    public function createCheckout(User $advertiser, array $data): CheckoutSessionData
    {
        $deposit = DB::transaction(function () use ($advertiser, $data) {
            $wallet = Wallet::query()->firstOrCreate(
                ['user_id' => $advertiser->id],
                ['currency' => config('platform.default_currency', 'USD')]
            );

            $transaction = Transaction::query()->create([
                'user_id' => $advertiser->id,
                'wallet_id' => $wallet->id,
                'type' => 'deposit',
                'reference' => 'PAY-' . Str::upper(Str::random(14)),
                'amount' => $data['amount'],
                'fee' => 0,
                'currency' => $wallet->currency,
                'status' => 'pending',
                'meta' => [
                    'gateway' => $data['gateway'],
                    'flow' => 'checkout',
                ],
            ]);

            return Deposit::query()->create([
                'user_id' => $advertiser->id,
                'transaction_id' => $transaction->id,
                'gateway' => $data['gateway'],
            ])->load('transaction');
        });

        return $this->gatewayManager->driver($data['gateway'])->createCheckout($deposit);
    }

    public function processWebhook(string $gateway, Request $request): array
    {
        $payload = $this->gatewayManager->driver($gateway)->handleWebhook($request);
        $deposit = $this->depositRepository->findPendingByReference($payload['reference']);

        if ($deposit === null) {
            return [
                'status' => 'ignored',
                'reason' => 'deposit_not_found',
                'reference' => $payload['reference'],
            ];
        }

        $deposit->transaction->forceFill([
            'status' => $payload['status'],
            'meta' => [
                ...($deposit->transaction->meta ?? []),
                'webhook' => $payload['raw'],
            ],
        ])->save();

        if ($payload['status'] === 'completed') {
            $wallet = Wallet::query()->where('user_id', $deposit->user_id)->first();
            if ($wallet) {
                $wallet->increment('balance', $deposit->transaction->amount);
            }
        }

        return [
            'status' => 'processed',
            'reference' => $payload['reference'],
            'transaction_status' => $payload['status'],
        ];
    }
}
