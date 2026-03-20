<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Fraud\BlacklistIpRequest;
use App\Services\Fraud\FraudMonitoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FraudController extends Controller
{
    public function __construct(private readonly FraudMonitoringService $fraudMonitoringService)
    {
    }

    public function index(): View
    {
        return view('admin.fraud.index', [
            'fraud' => $this->fraudMonitoringService->dashboard(),
        ]);
    }

    public function storeBlacklist(BlacklistIpRequest $request): RedirectResponse
    {
        $entry = $this->fraudMonitoringService->blacklistIp($request->validated());

        return back()->with('status', "IP {$entry->ip_address} blacklisted.");
    }
}
