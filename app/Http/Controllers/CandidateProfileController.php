<?php

namespace App\Http\Controllers;

use App\Http\Requests\CandidateProfileRequest;
use App\Http\Resources\CandidateProfileResource;
use App\Services\CandidateProfileService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

// Always works on the logged-in user's own profile, so no ID can be tampered with
class CandidateProfileController extends Controller
{
    public function __construct(private CandidateProfileService $profiles) {}

    public function show(Request $request): CandidateProfileResource
    {
        abort_unless($request->user()->isCandidate(), 403);

        return new CandidateProfileResource($request->user()->candidateProfile()->with('skills')->firstOrFail());
    }

    public function save(CandidateProfileRequest $request): CandidateProfileResource
    {
        return new CandidateProfileResource($this->profiles->save($request->user(), $request->validated()));
    }

    public function destroy(Request $request): Response
    {
        abort_unless($request->user()->isCandidate(), 403);
        $this->profiles->delete($request->user()->candidateProfile()->firstOrFail());

        return response()->noContent();
    }
}
