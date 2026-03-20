<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSettingRequest;
use App\Services\Admin\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(private readonly SettingsService $settingsService)
    {
    }

    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => $this->settingsService->grouped(),
        ]);
    }

    public function store(StoreSettingRequest $request): RedirectResponse
    {
        $setting = $this->settingsService->store($request->validated());

        return back()->with('status', "Setting {$setting->key} saved.");
    }
}
