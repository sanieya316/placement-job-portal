<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CompanyController extends Controller
{
    public function __construct(private CompanyService $companies) {}

    public function show(Company $company): JsonResponse
    {
        return response()->json($company);
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        return response()->json($this->companies->create($request->user(), $request->validated()), 201);
    }

    public function update(UpdateCompanyRequest $request, Company $company): JsonResponse
    {
        return response()->json($this->companies->update($company, $request->validated()));
    }

    public function destroy(Company $company): Response
    {
        Gate::authorize('delete', $company);
        $this->companies->delete($company);

        return response()->noContent();
    }
}
