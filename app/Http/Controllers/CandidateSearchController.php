<?php

namespace App\Http\Controllers;

use App\Http\Requests\CandidateSearchRequest;
use App\Http\Resources\CandidateSearchResource;
use App\Services\CandidateSearchService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CandidateSearchController extends Controller
{
    public function index(CandidateSearchRequest $request, CandidateSearchService $search): AnonymousResourceCollection
    {
        return CandidateSearchResource::collection($search->search($request->validated()));
    }
}
