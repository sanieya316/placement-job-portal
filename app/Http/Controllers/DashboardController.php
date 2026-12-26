<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardService $dashboards): Response
    {
        $user = $request->user();

        return $user->isEmployer()
            ? Inertia::render('Dashboard/Employer', $dashboards->employer($user))
            : Inertia::render('Dashboard/Candidate', $dashboards->candidate($user));
    }
}
