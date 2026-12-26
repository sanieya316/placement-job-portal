<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOpportunityRequest;
use App\Http\Requests\UpdateOpportunityRequest;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class OpportunityController extends Controller
{
    public function __construct(private OpportunityService $opportunities) {}

    public function index(): JsonResponse
    {
        return response()->json($this->opportunities->listActive());
    }

    public function show(Opportunity $opportunity): JsonResponse
    {
        Gate::authorize('view', $opportunity);

        return response()->json($opportunity);
    }

    public function store(StoreOpportunityRequest $request): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();

        return response()->json($this->opportunities->create($company, $request->validated()), 201);
    }

    public function update(UpdateOpportunityRequest $request, Opportunity $opportunity): JsonResponse
    {
        return response()->json($this->opportunities->update($opportunity, $request->validated()));
    }

    public function destroy(Opportunity $opportunity): Response
    {
        Gate::authorize('delete', $opportunity);
        $this->opportunities->delete($opportunity);

        return response()->noContent();
    }
}
