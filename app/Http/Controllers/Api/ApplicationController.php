<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\Opportunity;
use App\Services\ApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ApplicationController extends Controller
{
    public function __construct(private ApplicationService $applications) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return ApplicationResource::collection($this->applications->listFor($request->user()));
    }

    public function store(Request $request, Opportunity $opportunity): JsonResponse
    {
        Gate::authorize('create', Application::class);
        abort_unless($opportunity->status === 'active', 404);

        $application = $this->applications->apply($request->user(), $opportunity);

        return (new ApplicationResource($application))->response()->setStatusCode(201);
    }
}
