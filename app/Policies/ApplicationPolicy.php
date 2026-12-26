<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\Opportunity;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        return $application->candidate_id === $user->id || $this->employs($user, $application);
    }

    public function create(User $user): bool
    {
        return $user->isCandidate();
    }

    // Only the hiring employer can change the status
    public function update(User $user, Application $application): bool
    {
        return $this->employs($user, $application);
    }

    // Only the candidate can withdraw
    public function delete(User $user, Application $application): bool
    {
        return $user->isCandidate() && $application->candidate_id === $user->id;
    }

    private function employs(User $user, Application $application): bool
    {
        return $user->isEmployer() && Opportunity::query()
            ->whereKey($application->opportunity_id)
            ->whereHas('company', fn ($query) => $query->where('user_id', $user->id))
            ->exists();
    }
}
