<?php

namespace App\Services;

use App\Models\CandidateProfile;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CandidateProfileService
{
    // Creates the profile, or updates it if the candidate already has one
    public function save(User $user, array $data): CandidateProfile
    {
        return DB::transaction(function () use ($user, $data) {
            $profile = $user->candidateProfile()->firstOrNew();
            $profile->fill(collect($data)->except('skills')->all())->save();

            if (array_key_exists('skills', $data)) {
                $ids = collect($data['skills'])
                    ->map(fn (string $name) => Skill::firstOrCreate(['name' => $name])->id);
                $profile->skills()->sync($ids);
            }

            return $profile->load('skills');
        });
    }

    public function delete(CandidateProfile $profile): void
    {
        $profile->delete();
    }
}
