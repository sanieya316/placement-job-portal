<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Skill;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class OpportunityService
{
    public function listActive(array $filters = []): LengthAwarePaginator
    {
        return Opportunity::open()
            ->with('company', 'skills')
            ->when($filters['q'] ?? null, fn (Builder $query, string $term) => $query->where(
                fn (Builder $q) => $q->whereLike('title', "%{$term}%")
                    ->orWhereHas('company', fn (Builder $c) => $c->whereLike('name', "%{$term}%"))
            ))
            ->when($filters['work_mode'] ?? null, fn (Builder $q, string $mode) => $q->where('work_mode', $mode))
            ->when($filters['city'] ?? null, fn (Builder $q, string $city) => $q->whereLike('city', "%{$city}%"))
            ->when($filters['type'] ?? null, fn (Builder $q, string $type) => $q->where('type', $type))
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
    }

    public function create(Company $company, array $data): Opportunity
    {
        $opportunity = $company->opportunities()->create(Arr::except($data, 'skills'));
        $this->syncSkills($opportunity, $data);

        return $opportunity;
    }

    public function update(Opportunity $opportunity, array $data): Opportunity
    {
        $opportunity->update(Arr::except($data, 'skills'));
        $this->syncSkills($opportunity, $data);

        return $opportunity;
    }

    private function syncSkills(Opportunity $opportunity, array $data): void
    {
        if (array_key_exists('skills', $data)) {
            $opportunity->skills()->sync(
                collect($data['skills'])->map(fn (string $name) => Skill::firstOrCreate(['name' => $name])->id)
            );
        }
    }

    public function delete(Opportunity $opportunity): void
    {
        $opportunity->delete();
    }
}
