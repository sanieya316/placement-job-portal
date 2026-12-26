<?php

namespace App\Policies;

use App\Models\Opportunity;
use App\Models\User;

class OpportunityPolicy
{
    public function view(User $user, Opportunity $opportunity): bool
    {
        return $opportunity->status === 'active' || $this->owns($user, $opportunity);
    }

    public function create(User $user): bool
    {
        return $user->isEmployer() && $user->company()->exists();
    }

    public function update(User $user, Opportunity $opportunity): bool
    {
        return $this->owns($user, $opportunity);
    }

    public function delete(User $user, Opportunity $opportunity): bool
    {
        return $this->owns($user, $opportunity);
    }

    private function owns(User $user, Opportunity $opportunity): bool
    {
        return $user->isEmployer()
            && $user->company()->whereKey($opportunity->company_id)->exists();
    }
}
