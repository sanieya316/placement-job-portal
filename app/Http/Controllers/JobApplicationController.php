<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplyRequest;
use App\Models\Opportunity;
use App\Services\ApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class JobApplicationController extends Controller
{
    public function store(ApplyRequest $request, Opportunity $opportunity, ApplicationService $applications): RedirectResponse
    {
        // Stored on the private disk: resumes have no public URL
        // A random name means the user's filename never reaches the file system
        $file = $request->file('resume');
        $path = $file?->storeAs('resumes/'.$request->user()->id, Str::uuid().'.'.$file->extension(), 'local') ?: null;

        try {
            $applications->apply($request->user(), $opportunity, [
                'cover_letter' => $request->validated('cover_letter'),
                'resume_path' => $path,
            ]);
        } catch (Throwable $e) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $e;
        }

        return redirect()->route('jobs.show', $opportunity)->with('success', 'Application submitted.');
    }
}
