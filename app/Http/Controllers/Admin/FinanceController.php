<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTransactionStatusRequest;
use App\Services\Admin\FinanceManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function __construct(private readonly FinanceManagementService $financeService)
    {
    }

    public function index(): View
    {
        return view('admin.finance.index', [
            'deposits' => $this->financeService->deposits(),
            'withdrawals' => $this->financeService->withdrawals(),
        ]);
    }

    public function updateDeposit(UpdateTransactionStatusRequest $request, int $deposit): RedirectResponse
    {
        $updated = $this->financeService->updateDepositStatus($deposit, $request->validated('status'));

        return back()->with('status', "Deposit {$updated->transaction->reference} updated.");
    }

    public function updateWithdrawal(UpdateTransactionStatusRequest $request, int $withdrawal): RedirectResponse
    {
        $updated = $this->financeService->updateWithdrawalStatus($withdrawal, $request->validated('status'));

        return back()->with('status', "Withdrawal {$updated->transaction->reference} updated.");
    }
}
