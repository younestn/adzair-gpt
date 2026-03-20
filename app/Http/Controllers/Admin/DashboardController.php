<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminDashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly AdminDashboardService $dashboardService)
    {
    }

    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'overview' => $this->dashboardService->overview(),
        ]);
    }
}
