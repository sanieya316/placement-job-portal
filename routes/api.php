<?php

use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\CandidateProfileController;
use App\Http\Controllers\OpportunityController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::apiResource('opportunities', OpportunityController::class)->only('index', 'show');
        Route::apiResource('opportunities', OpportunityController::class)
            ->only('store', 'update', 'destroy')
            ->middleware('ability:opportunities:write');

        Route::get('candidate/profile', [CandidateProfileController::class, 'show']);
        Route::put('candidate/profile', [CandidateProfileController::class, 'save'])
            ->middleware('ability:profile:write');

        Route::post('opportunities/{opportunity}/apply', [ApplicationController::class, 'store'])
            ->middleware('ability:applications:create');
        Route::get('applications', [ApplicationController::class, 'index']);
    });
});
