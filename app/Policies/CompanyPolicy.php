<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function create(User $user): bool
    {
        return $user->isEmployer() && ! $user->company()->exists();
    }

    public function update(User $user, Company $company): bool
    {
        return $user->isEmployer() && $company->user_id === $user->id;
    }

    public function delete(User $user, Company $company): bool
    {
        return $this->update($user, $company);
    }
}
