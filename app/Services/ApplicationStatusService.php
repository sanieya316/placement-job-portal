<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\User;
use App\Notifications\ApplicationStatusChangedNotification;
use Illuminate\Support\Facades\DB;

class ApplicationStatusService
{
    public const TRANSITIONS = [
        'submitted' => ['screening', 'rejected', 'withdrawn'],
        'screening' => ['interview', 'rejected', 'withdrawn'],
        'interview' => ['offered', 'rejected', 'withdrawn'],
        'offered' => ['hired', 'rejected', 'withdrawn'],
        'hired' => [],
        'rejected' => [],
        'withdrawn' => [],
    ];

    public function transition(User $actor, Application $application, string $next): Application
    {
        return DB::transaction(function () use ($actor, $application, $next) {
            // Lock the row so two requests cannot both move the same stage
            $current = Application::query()->lockForUpdate()->findOrFail($application->id);
            $from = $current->status;

            abort_unless(
                in_array($next, self::TRANSITIONS[$from] ?? [], true),
                422,
                "Cannot move an application from {$from} to {$next}."
            );

            $current->forceFill(['status' => $next])->save();

            $history = $current->statusHistories()->make(['from_status' => $from, 'to_status' => $next]);
            $history->forceFill(['changed_by' => $actor->id])->save();

            ActivityLog::record($actor, 'application.status_changed', $current, ['from' => $from, 'to' => $next]);

            $current->load('candidate', 'opportunity.company');
            $current->candidate->notify(
                (new ApplicationStatusChangedNotification($current->opportunity->title, $from, $next))->afterCommit()
            );

            return $current;
        });
    }
}
