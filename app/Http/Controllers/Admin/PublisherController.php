<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Http\Requests\Admin\UserFilterRequest;
use App\Services\Admin\UserManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublisherController extends Controller
{
    public function __construct(private readonly UserManagementService $userManagementService)
    {
    }

    public function index(UserFilterRequest $request): View
    {
        return view('admin.publishers.index', [
            'publishers' => $this->userManagementService->publishers($request->validated()),
            'filters' => $request->validated(),
        ]);
    }

    public function updateStatus(UpdateUserStatusRequest $request, int $publisher): RedirectResponse
    {
        $user = $this->userManagementService->updateStatus('publisher', $publisher, $request->validated());

        return back()->with('status', "Publisher {$user->name} updated.");
    }
}
