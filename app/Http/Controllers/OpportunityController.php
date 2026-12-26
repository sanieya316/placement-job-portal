<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOpportunityRequest;
use App\Http\Requests\UpdateOpportunityRequest;
use App\Http\Resources\OpportunityResource;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class OpportunityController extends Controller
{
    public function __construct(private OpportunityService $opportunities) {}

    public function index(): AnonymousResourceCollection
    {
        return OpportunityResource::collection($this->opportunities->listActive());
    }

    public function show(Opportunity $opportunity): OpportunityResource
    {
        Gate::authorize('view', $opportunity);

        return new OpportunityResource($opportunity->load('company'));
    }

    public function store(StoreOpportunityRequest $request): OpportunityResource
    {
        $company = $request->user()->company()->firstOrFail();

        return new OpportunityResource($this->opportunities->create($company, $request->validated()));
    }

    public function update(UpdateOpportunityRequest $request, Opportunity $opportunity): OpportunityResource
    {
        return new OpportunityResource($this->opportunities->update($opportunity, $request->validated()));
    }

    public function destroy(Opportunity $opportunity): Response
    {
        Gate::authorize('delete', $opportunity);
        $this->opportunities->delete($opportunity);

        return response()->noContent();
    }
}
