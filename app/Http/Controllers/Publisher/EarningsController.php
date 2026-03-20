<?php

namespace App\Http\Controllers\Publisher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Publisher\StoreWithdrawalRequest;
use App\Models\Withdrawal;
use App\Services\Publisher\PublisherFinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EarningsController extends Controller
{
    public function __construct(private readonly PublisherFinanceService $financeService)
    {
    }

    public function index(): View
    {
        $publisher = auth()->user();

        return view('publisher.earnings.index', [
            'wallet' => $this->financeService->wallet($publisher),
            'withdrawals' => Withdrawal::query()->where('user_id', $publisher->id)->with('transaction')->latest('id')->paginate(10),
        ]);
    }

    public function createWithdrawal(): View
    {
        return view('publisher.earnings.create-withdrawal');
    }

    public function storeWithdrawal(StoreWithdrawalRequest $request): RedirectResponse
    {
        $withdrawal = $this->financeService->requestWithdrawal($request->user(), $request->validated());

        return redirect()->route('publisher.earnings.index')
            ->with('status', "Withdrawal request via {$withdrawal->gateway} submitted.");
    }
}
