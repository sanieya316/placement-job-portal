<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOpportunityRequest;
use App\Http\Resources\OpportunityResource;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class JobPageController extends Controller
{
    public function __construct(private OpportunityService $opportunities) {}

    public function index(): Response
    {
        return Inertia::render('Jobs/Index', [
            'jobs' => OpportunityResource::collection($this->opportunities->listActive()),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Opportunity::class);

        return Inertia::render('Jobs/Create');
    }

    public function store(StoreOpportunityRequest $request): RedirectResponse
    {
        $company = $request->user()->company()->firstOrFail();
        $this->opportunities->create($company, $request->validated());

        return redirect()->route('dashboard')->with('success', 'Opportunity saved.');
    }
}
