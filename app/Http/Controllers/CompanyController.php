<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CompanyController extends Controller
{
    public function __construct(private CompanyService $companies) {}

    public function show(Company $company): CompanyResource
    {
        return new CompanyResource($company);
    }

    public function store(StoreCompanyRequest $request): CompanyResource
    {
        return new CompanyResource($this->companies->create($request->user(), $request->validated()));
    }

    public function update(UpdateCompanyRequest $request, Company $company): CompanyResource
    {
        return new CompanyResource($this->companies->update($company, $request->validated()));
    }

    public function destroy(Company $company): Response
    {
        Gate::authorize('delete', $company);
        $this->companies->delete($company);

        return response()->noContent();
    }
}
