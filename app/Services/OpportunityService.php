<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Opportunity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OpportunityService
{
    public function listActive(): LengthAwarePaginator
    {
        return Opportunity::active()->with('company')->latest()->paginate(15);
    }

    public function create(Company $company, array $data): Opportunity
    {
        return $company->opportunities()->create($data);
    }

    public function update(Opportunity $opportunity, array $data): Opportunity
    {
        $opportunity->update($data);

        return $opportunity;
    }

    public function delete(Opportunity $opportunity): void
    {
        $opportunity->delete();
    }
}
