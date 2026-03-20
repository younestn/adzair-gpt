<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Http\Requests\Admin\UserFilterRequest;
use App\Services\Admin\UserManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdvertiserController extends Controller
{
    public function __construct(private readonly UserManagementService $userManagementService)
    {
    }

    public function index(UserFilterRequest $request): View
    {
        return view('admin.advertisers.index', [
            'advertisers' => $this->userManagementService->advertisers($request->validated()),
            'filters' => $request->validated(),
        ]);
    }

    public function updateStatus(UpdateUserStatusRequest $request, int $advertiser): RedirectResponse
    {
        $user = $this->userManagementService->updateStatus('advertiser', $advertiser, $request->validated());

        return back()->with('status', "Advertiser {$user->name} updated.");
    }
}
