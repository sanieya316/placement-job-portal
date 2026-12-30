<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\Opportunity;
use App\Models\User;

class DashboardService
{
    public function candidate(User $user): array
    {
        $profile = $user->candidateProfile()->with('skills')->first();

        $fields = [
            'Headline' => $profile?->headline,
            'Bio' => $profile?->bio,
            'Education' => $profile?->education,
            'Experience' => $profile?->experience,
            'Skills' => $profile?->skills->all(),
        ];
        $missing = array_keys(array_filter($fields, fn ($value) => empty($value)));

        $timeline = ApplicationStatusHistory::query()
            ->whereHas('application', fn ($q) => $q->where('candidate_id', $user->id))
            ->with('application.opportunity.company')
            ->latest('id')
            ->limit(6)
            ->get()
            ->map(fn (ApplicationStatusHistory $history) => [
                'id' => $history->id,
                'status' => $history->to_status,
                'job' => $history->application->opportunity->title,
                'company' => $history->application->opportunity->company->name,
                'date' => $history->created_at->format('d M Y'),
            ]);

        return [
            'completeness' => (int) round((count($fields) - count($missing)) / count($fields) * 100),
            'missing' => $missing,
            'statusCounts' => $this->countByStatus($user->applications()->getQuery()),
            'timeline' => $timeline,
            'activeJobs' => Opportunity::open()->count(),
        ];
    }

    public function employer(User $user): array
    {
        $company = $user->company;
        $jobs = Opportunity::query()->forCompany($company?->id ?? 0);
        $applications = Application::query()
            ->whereIn('opportunity_id', (clone $jobs)->select('id'));
        $counts = $this->countByStatus($applications);

        return [
            'companyName' => $company?->name,
            'jobs' => [
                'published' => (clone $jobs)->active()->count(),
                'pending' => (clone $jobs)->where('status', 'draft')->count(),
            ],
            'funnel' => [
                'total' => array_sum($counts),
                // Everyone past the first review and still in the running
                'shortlisted' => ($counts['screening'] ?? 0) + ($counts['interview'] ?? 0) + ($counts['offered'] ?? 0),
                'hired' => $counts['hired'] ?? 0,
            ],
        ];
    }

    private function countByStatus($query): array
    {
        return $query->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();
    }
}
