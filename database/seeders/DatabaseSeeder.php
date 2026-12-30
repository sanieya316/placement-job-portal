<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// Synthetic data only. Every account uses the password "password".
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $skills = collect(['PHP', 'Laravel', 'Vue', 'SQL'])
            ->map(fn (string $name) => Skill::create(['name' => $name]));

        $jobs = collect();

        foreach (['A', 'B'] as $letter) {
            $employer = $this->makeUser("Employer $letter", 'employer');
            $company = $employer->company()->create(['name' => "Sample Company $letter"]);
            $company->forceFill(['is_verified' => true])->save();

            $jobs->push($company->opportunities()->create([
                'title' => "Junior Developer $letter",
                'description' => 'Sample job for testing.',
                'location' => 'Remote',
                'status' => 'active',
                'work_mode' => $letter === 'A' ? 'remote' : 'hybrid',
                'city' => $letter === 'A' ? 'Islamabad' : 'Rawalpindi',
                'type' => $letter === 'A' ? 'full-time' : 'internship',
                'deadline' => today()->addDays(30),
            ]));
            $jobs->last()->skills()->attach($skills->take(2)->pluck('id'));
        }

        // An expired job, to show the Closed / Expired state
        $jobs->last()->company->opportunities()->create([
            'title' => 'Expired Internship B',
            'description' => 'Sample expired job.',
            'status' => 'active',
            'type' => 'internship',
            'deadline' => today()->subDay(),
        ]);

        foreach ([1, 2, 3] as $number) {
            $candidate = $this->makeUser("Candidate $number", 'candidate');

            $profile = $candidate->candidateProfile()->create([
                'is_public' => $number !== 3,
                'city' => 'Rawalpindi',
                'experience_years' => $number,
                'headline' => 'Aspiring developer',
                'education' => ['Sample University'],
                'experience' => ['Sample internship'],
            ]);
            $profile->skills()->attach($skills->take($number)->pluck('id'));

            $application = new Application;
            $application->forceFill([
                'opportunity_id' => $jobs->first()->id,
                'candidate_id' => $candidate->id,
                'status' => 'submitted',
            ])->save();

            $application->statusHistories()->create(['to_status' => 'submitted']);

            $status = [1 => 'submitted', 2 => 'screening', 3 => 'hired'][$number];

            if ($status !== 'submitted') {
                $application->forceFill(['status' => $status])->save();
                $application->statusHistories()->create(['from_status' => 'submitted', 'to_status' => $status]);
            }
        }
    }

    private function makeUser(string $name, string $role): User
    {
        $user = new User([
            'name' => $name,
            'email' => str($name)->slug('.').'@example.com',
            'password' => Hash::make('password'),
        ]);
        $user->forceFill(['role' => $role, 'email_verified_at' => now()])->save();

        return $user;
    }
}
