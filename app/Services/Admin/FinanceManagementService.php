<?php

namespace App\Services\Admin;

use App\Repositories\Admin\FinanceRepository;

class FinanceManagementService
{
    public function __construct(private readonly FinanceRepository $financeRepository)
    {
    }

    public function deposits()
    {
        return $this->financeRepository->deposits();
    }

    public function withdrawals()
    {
        return $this->financeRepository->withdrawals();
    }

    public function updateDepositStatus(int $depositId, string $status)
    {
        $deposit = $this->financeRepository->depositOrFail($depositId);
        $deposit->transaction->forceFill(['status' => $status])->save();

        return $deposit;
    }

    public function updateWithdrawalStatus(int $withdrawalId, string $status)
    {
        $withdrawal = $this->financeRepository->withdrawalOrFail($withdrawalId);
        $withdrawal->transaction->forceFill(['status' => $status])->save();

        return $withdrawal;
    }
}
