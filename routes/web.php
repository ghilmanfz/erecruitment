<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\OtpLoginController;
use App\Http\Controllers\Candidate\JobController;
use App\Http\Controllers\Candidate\ApplicationController;
use App\Http\Controllers\Candidate\DashboardController;
use App\Http\Controllers\Candidate\ProfileController;

// Guest routes (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect('/jobs'));

    // OTP Authentication
    Route::get('/login', [OtpLoginController::class, 'showRequestForm'])->name('login');
    Route::post('/login/otp', [OtpLoginController::class, 'requestOtp'])->name('otp.request');
    Route::get('/verify-otp', [OtpLoginController::class, 'showVerifyForm'])->name('otp.verify');
    Route::post('/verify-otp', [OtpLoginController::class, 'verify'])->name('otp.verify.submit');
});

// Logout (authenticated)
Route::post('/logout', [OtpLoginController::class, 'logout'])->name('logout')->middleware('auth');

// Public job listing (bisa diakses tanpa login)
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{jobListing:slug}', [JobController::class, 'show'])->name('jobs.show');

// Authenticated routes (kandidat)
Route::middleware(['auth'])->group(function () {
    // Candidate Dashboard & Profile
    Route::prefix('candidate')->name('candidate.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Profile Management
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
        
        // Profile photo view (private file access)
        Route::get('/profile/{profile}/photo', function (\App\Models\CandidateProfile $profile) {
            if (!$profile->photo_path || $profile->user_id !== auth()->id()) {
                abort(404);
            }
            return \Storage::disk('private')->response($profile->photo_path);
        })->name('profile.photo');
        
        // My Applications (renamed from previous routes)
        Route::get('/applications', [DashboardController::class, 'applications'])->name('applications');
        Route::get('/applications/{application}', [DashboardController::class, 'showApplication'])->name('application.show');
    });

    // Apply job (butuh login)
    Route::get('/jobs/{jobListing:slug}/apply', [ApplicationController::class, 'create'])->name('jobs.apply');
    Route::post('/jobs/{jobListing:slug}/apply', [ApplicationController::class, 'store'])->name('jobs.apply.submit');

    // OLD ROUTES - Redirect to new candidate routes for consistency
    Route::get('/applications', fn() => redirect()->route('candidate.applications'))->name('applications.index');
    Route::get('/applications/{application}', fn($application) => redirect()->route('candidate.application.show', $application))->name('applications.show');
    Route::post('/applications/{application}/withdraw', [ApplicationController::class, 'withdraw'])->name('applications.withdraw');
    
    // Download CV file
    Route::get('/files/{fileAsset}/download', function (\App\Models\FileAsset $fileAsset) {
        // Security: Only owner or admin can download
        if (auth()->id() !== $fileAsset->owner_id && !auth()->user()->hasRole('admin')) {
            abort(403, 'Unauthorized');
        }
        
        return \Storage::disk($fileAsset->disk)->download($fileAsset->path, $fileAsset->original_name);
    })->name('files.download');
});

