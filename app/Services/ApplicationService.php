<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class ApplicationService
{
    // Candidates see their own applications; employers see those for their jobs
    public function listFor(User $user): LengthAwarePaginator
    {
        $query = Application::query()->with('opportunity.company')->latest('id');

        if ($user->isEmployer()) {
            $query->with('candidate')
                ->whereHas('opportunity.company', fn ($q) => $q->where('user_id', $user->id));
        } else {
            $query->where('candidate_id', $user->id);
        }

        return $query->paginate(15);
    }

    public function apply(User $candidate, Opportunity $opportunity, array $details = []): Application
    {
        try {
            return DB::transaction(function () use ($candidate, $opportunity, $details) {
                $application = new Application;
                $application->forceFill([
                    'opportunity_id' => $opportunity->id,
                    'candidate_id' => $candidate->id,
                    'status' => 'submitted',
                    'cover_letter' => $details['cover_letter'] ?? null,
                    'resume_path' => $details['resume_path'] ?? null,
                ])->save();

                $application->statusHistories()->create(['to_status' => 'submitted']);

                return $application->load('opportunity.company');
            });
        } catch (UniqueConstraintViolationException) {
            abort(409, 'You have already applied to this opportunity.');
        }
    }
}
