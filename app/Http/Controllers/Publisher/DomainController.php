<?php

namespace App\Http\Controllers\Publisher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Publisher\StoreDomainRequest;
use App\Services\Publisher\DomainService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DomainController extends Controller
{
    public function __construct(private readonly DomainService $domainService)
    {
    }

    public function index(): View
    {
        return view('publisher.domains.index', [
            'domains' => $this->domainService->paginated(auth()->user()),
            'domainService' => $this->domainService,
        ]);
    }

    public function create(): View
    {
        return view('publisher.domains.create');
    }

    public function store(StoreDomainRequest $request): RedirectResponse
    {
        $domain = $this->domainService->create($request->user(), $request->validated());

        return redirect()->route('publisher.domains.index')
            ->with('status', "Domain {$domain->domain} submitted for verification.");
    }

    public function verify(int $domain): RedirectResponse
    {
        $verifiedDomain = $this->domainService->markVerified(auth()->user(), $domain);

        return back()->with('status', "Domain {$verifiedDomain->domain} marked as verified.");
    }
}
