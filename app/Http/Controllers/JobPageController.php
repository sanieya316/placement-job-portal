<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobFilterRequest;
use App\Http\Requests\StoreOpportunityRequest;
use App\Http\Resources\OpportunityResource;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class JobPageController extends Controller
{
    public function __construct(private OpportunityService $opportunities) {}

    public function index(JobFilterRequest $request): Response
    {
        $filters = $request->validated();

        return Inertia::render('Jobs/Index', [
            'jobs' => OpportunityResource::collection($this->opportunities->listActive($filters)),
            'filters' => (object) $filters,
            'workModes' => Opportunity::WORK_MODES,
            'types' => Opportunity::TYPES,
        ]);
    }

    public function show(Request $request, Opportunity $opportunity): Response
    {
        Gate::authorize('view', $opportunity);
        $user = $request->user();

        $state = null;
        if ($user->isCandidate()) {
            $applied = $opportunity->applications()->where('candidate_id', $user->id)->exists();
            $state = $applied ? 'applied' : ($opportunity->isOpen() ? 'apply' : 'closed');
        }

        return Inertia::render('Jobs/Show', [
            'job' => (new OpportunityResource($opportunity->load('company', 'skills')))->response($request)->getData(true)['data'],
            'isOpen' => $opportunity->isOpen(),
            'applyState' => $state,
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
