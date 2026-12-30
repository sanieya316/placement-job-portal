<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

// The only way to read a resume: the applicant or the hiring employer
class ResumeController extends Controller
{
    public function show(Application $application): StreamedResponse
    {
        Gate::authorize('view', $application);

        $path = $application->resume_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download(
            $path,
            "resume-{$application->id}.".pathinfo($path, PATHINFO_EXTENSION),
            ['X-Content-Type-Options' => 'nosniff'],
        );
    }
}
