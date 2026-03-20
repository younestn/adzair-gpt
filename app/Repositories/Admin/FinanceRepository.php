<?php

namespace App\Repositories\Admin;

use App\Models\Deposit;
use App\Models\Withdrawal;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FinanceRepository
{
    public function deposits(int $perPage = 15): LengthAwarePaginator
    {
        return Deposit::query()->with(['advertiser', 'transaction'])->latest('id')->paginate($perPage);
    }

    public function withdrawals(int $perPage = 15): LengthAwarePaginator
    {
        return Withdrawal::query()->with(['publisher', 'transaction'])->latest('id')->paginate($perPage);
    }

    public function depositOrFail(int $id): Deposit
    {
        return Deposit::query()->with('transaction')->findOrFail($id);
    }

    public function withdrawalOrFail(int $id): Withdrawal
    {
        return Withdrawal::query()->with('transaction')->findOrFail($id);
    }
}
