<?php

namespace App\Http\Controllers\Publisher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Publisher\StoreZoneRequest;
use App\Models\Domain;
use App\Services\Publisher\ZoneService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ZoneController extends Controller
{
    public function __construct(private readonly ZoneService $zoneService)
    {
    }

    public function index(): View
    {
        return view('publisher.zones.index', [
            'zones' => $this->zoneService->paginated(auth()->user()),
        ]);
    }

    public function create(): View
    {
        return view('publisher.zones.create', [
            'domains' => Domain::query()->where('user_id', auth()->id())->where('status', 'verified')->orderBy('domain')->get(),
        ]);
    }

    public function store(StoreZoneRequest $request): RedirectResponse
    {
        $zone = $this->zoneService->create($request->user(), $request->validated());

        return redirect()->route('publisher.zones.index')
            ->with('status', "Ad zone {$zone->name} created.");
    }
}
