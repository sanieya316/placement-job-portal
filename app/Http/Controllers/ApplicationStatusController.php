<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Services\ApplicationStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ApplicationStatusController extends Controller
{
    public function update(Request $request, Application $application, ApplicationStatusService $statuses): ApplicationResource
    {
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(ApplicationStatusService::TRANSITIONS))],
        ]);

        // Candidates may only withdraw their own; employers move their own company's, but never withdraw
        Gate::authorize($data['status'] === 'withdrawn' ? 'delete' : 'update', $application);

        return new ApplicationResource($statuses->transition($request->user(), $application, $data['status']));
    }
}
