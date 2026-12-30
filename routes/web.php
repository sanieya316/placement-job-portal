<?php

use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\ApplicationStatusController;
use App\Http\Controllers\CandidateProfileController;
use App\Http\Controllers\CandidateSearchController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobPageController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResumeController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/jobs', [JobPageController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/create', [JobPageController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobPageController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{opportunity}', [JobPageController::class, 'show'])->name('jobs.show');
    Route::post('/jobs/{opportunity}/apply', [JobApplicationController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('jobs.apply');

    Route::get('/candidates', [CandidateSearchController::class, 'index'])->name('candidates.index');
    Route::patch('/applications/{application}/status', [ApplicationStatusController::class, 'update'])
        ->name('applications.status');
    Route::get('/applications/{application}/resume', [ResumeController::class, 'show'])
        ->name('applications.resume');
    Route::patch('/admin/opportunities/{opportunity}/close', [ModerationController::class, 'close'])
        ->name('admin.opportunities.close');

    Route::apiResource('companies', CompanyController::class)->except('index');
    Route::apiResource('opportunities', OpportunityController::class);

    Route::get('/candidate-profile', [CandidateProfileController::class, 'show']);
    Route::put('/candidate-profile', [CandidateProfileController::class, 'save']);
    Route::delete('/candidate-profile', [CandidateProfileController::class, 'destroy']);
});

require __DIR__.'/auth.php';
