<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobListing;

class JobController extends Controller
{
    /**
     * Display job listings
     */
    public function index()
    {
        $jobs = JobListing::query()
            ->where('is_published', true)
            ->where(function($query) {
                $query->whereNull('closes_at')
                      ->orWhere('closes_at', '>', now());
            })
            ->latest()
            ->paginate(12);

        return view('candidate.jobs.index', compact('jobs'));
    }

    /**
     * Display job detail
     */
    public function show(JobListing $jobListing)
    {
        // Check if job is accessible
        if (!$jobListing->is_published) {
            abort(404, 'Lowongan tidak ditemukan.');
        }

        if ($jobListing->closes_at && $jobListing->closes_at < now()) {
            abort(404, 'Lowongan sudah ditutup.');
        }

        // Check if user already applied
        $hasApplied = auth()->check() 
            ? auth()->user()->applications()
                ->where('job_listing_id', $jobListing->id)
                ->exists()
            : false;

        return view('candidate.jobs.show', compact('jobListing', 'hasApplied'));
    }
}
