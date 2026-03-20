<?php

namespace App\Repositories\Payments;

use App\Models\Deposit;

class DepositPaymentRepository
{
    public function findPendingByReference(string $reference): ?Deposit
    {
        return Deposit::query()
            ->whereHas('transaction', fn ($query) => $query->where('reference', $reference))
            ->with('transaction')
            ->first();
    }
}
