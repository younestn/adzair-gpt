<?php

namespace App\Http\Controllers\Advertiser;

use App\Http\Controllers\Controller;
use App\Http\Requests\Advertiser\StoreDepositRequest;
use App\Models\Deposit;
use App\Services\Advertiser\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function __construct(private readonly WalletService $walletService)
    {
    }

    public function index(): View
    {
        $user = auth()->user();

        return view('advertiser.deposits.index', [
            'wallet' => $this->walletService->getOrCreateWallet($user),
            'deposits' => Deposit::query()->where('user_id', $user->id)->with('transaction')->latest('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('advertiser.deposits.create');
    }

    public function store(StoreDepositRequest $request): RedirectResponse
    {
        $deposit = $this->walletService->requestDeposit($request->user(), $request->validated());

        return redirect()
            ->route('advertiser.deposits.index')
            ->with('status', "Deposit request via {$deposit->gateway} submitted successfully.");
    }
}
