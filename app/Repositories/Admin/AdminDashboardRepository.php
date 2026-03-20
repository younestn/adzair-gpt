<?php

namespace App\Repositories\Admin;

use App\Models\Campaign;
use App\Models\Deposit;
use App\Models\Domain;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class AdminDashboardRepository
{
    public function kpis(): array
    {
        return [
            'advertisers' => User::query()->where('role', 'advertiser')->count(),
            'publishers' => User::query()->where('role', 'publisher')->count(),
            'active_campaigns' => Campaign::query()->where('status', 'active')->count(),
            'pending_domains' => Domain::query()->where('status', 'pending_verification')->count(),
            'pending_deposits' => Deposit::query()->whereHas('transaction', fn ($query) => $query->where('status', 'pending'))->count(),
            'pending_withdrawals' => Withdrawal::query()->whereHas('transaction', fn ($query) => $query->where('status', 'pending'))->count(),
            'revenue' => (float) Transaction::query()->where('type', 'deposit')->where('status', 'completed')->sum(DB::raw('amount - fee')),
        ];
    }
}
