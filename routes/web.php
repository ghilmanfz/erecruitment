<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\OtpLoginController;
use App\Http\Controllers\Candidate\JobController;
use App\Http\Controllers\Candidate\ApplicationController;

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
    // Apply job (butuh login)
    Route::get('/jobs/{jobListing:slug}/apply', [ApplicationController::class, 'create'])->name('jobs.apply');
    Route::post('/jobs/{jobListing:slug}/apply', [ApplicationController::class, 'store'])->name('jobs.apply.submit');

    // My applications
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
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

