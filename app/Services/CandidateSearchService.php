<?php

namespace App\Services;

use App\Models\CandidateProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class CandidateSearchService
{
    public function search(array $filters): LengthAwarePaginator
    {
        return CandidateProfile::query()
            // Privacy filter: only candidates who opted in
            ->where('is_public', true)
            ->with('user:id,name', 'skills')
            // A candidate must have every requested skill
            ->when($filters['skills'] ?? null, function (Builder $query, array $skills) {
                foreach ($skills as $skill) {
                    $query->whereHas('skills', fn (Builder $q) => $q->where('name', $skill));
                }
            })
            ->when($filters['city'] ?? null, fn (Builder $q, string $city) => $q->where('city', $city))
            ->when($filters['min_experience'] ?? null, fn (Builder $q, $years) => $q->where('experience_years', '>=', $years))
            ->when($filters['q'] ?? null, fn (Builder $query, string $term) => $query->where(
                fn (Builder $q) => $q->whereLike('headline', "%{$term}%")
                    ->orWhereLike('bio', "%{$term}%")
            ))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
    }
}
