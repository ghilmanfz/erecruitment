<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\FileAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    /**
     * My applications list
     */
    public function index()
    {
        $applications = auth()->user()->applications()
            ->with('jobListing')
            ->latest()
            ->paginate(10);

        return view('candidate.applications.index', compact('applications'));
    }

    /**
     * Application detail
     */
    public function show($id)
    {
        $application = auth()->user()->applications()
            ->with(['jobListing', 'cvFile', 'interviews'])
            ->findOrFail($id);

        return view('candidate.applications.show', compact('application'));
    }

    /**
     * Show apply form
     */
    public function create(JobListing $jobListing)
    {
        // Check if job is still open
        if ($jobListing->closes_at && $jobListing->closes_at < now()) {
            return redirect()->route('jobs.index')
                ->with('error', 'Lowongan sudah ditutup.');
        }

        if (!$jobListing->is_published) {
            return redirect()->route('jobs.index')
                ->with('error', 'Lowongan tidak tersedia.');
        }

        // Check if already applied
        if (auth()->user()->applications()->where('job_listing_id', $jobListing->id)->exists()) {
            return redirect()->route('jobs.show', $jobListing)
                ->with('error', 'Anda sudah melamar posisi ini.');
        }

        return view('candidate.jobs.apply', compact('jobListing'));
    }

    /**
     * Submit application
     */
    public function store(Request $request, JobListing $jobListing)
    {
        $request->validate([
            'cover_letter' => 'nullable|string|max:2000',
            'cv_file' => [
                'required',
                'file',
                'mimes:pdf',
                'max:5120', // 5MB
                'mimetypes:application/pdf', // Double-check MIME type
            ],
            'screening_answers' => 'sometimes|array',
            'screening_answers.*.question' => 'required|string|max:500',
            'screening_answers.*.answer' => 'required|string|max:2000',
        ], [
            'cv_file.required' => 'CV wajib diupload.',
            'cv_file.mimes' => 'CV harus berformat PDF.',
            'cv_file.max' => 'Ukuran CV maksimal 5MB.',
            'cv_file.mimetypes' => 'File harus berformat PDF yang valid.',
        ]);

        DB::beginTransaction();
        try {
            // Upload CV to private storage
            $cvFile = $request->file('cv_file');
            
            // Security: Sanitize filename
            $sanitizedName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $cvFile->getClientOriginalName());
            
            $path = $cvFile->store('cvs', 'private');

            $fileAsset = FileAsset::create([
                'disk' => 'private',
                'path' => $path,
                'original_name' => $sanitizedName,
                'mime_type' => $cvFile->getMimeType(),
                'size' => $cvFile->getSize(),
                'extension' => $cvFile->getClientOriginalExtension(),
                'checksum' => hash_file('sha256', $cvFile->getRealPath()),
                'owner_id' => auth()->id(),
            ]);

            // Create application
            $application = auth()->user()->applications()->create([
                'job_listing_id' => $jobListing->id,
                'cover_letter' => $request->cover_letter,
                'screening_answers' => $request->screening_answers ?? [],
                'cv_file_id' => $fileAsset->id,
                'status' => 'pending',
            ]);

            DB::commit();

            // TODO: Send notification to HR
            // event(new ApplicationSubmitted($application));

            return redirect()->route('candidate.application.show', $application)
                ->with('success', 'Lamaran berhasil dikirim! Kami akan menghubungi Anda segera.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete uploaded file if failed
            if (isset($path)) {
                Storage::disk('private')->delete($path);
            }

            // Log the error for debugging
            \Log::error('Application submission failed: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'job_listing_id' => $jobListing->id,
                'exception' => $e,
            ]);

            return back()->withInput()
                ->with('error', 'Gagal mengirim lamaran: ' . $e->getMessage());
        }
    }

    /**
     * Withdraw application
     */
    public function withdraw($id)
    {
        $application = auth()->user()->applications()->findOrFail($id);

        $newStatus = \App\Enums\ApplicationStatus::WITHDRAWN;
        
        if (!$application->status->canTransitionTo($newStatus)) {
            return back()->with('error', 
                'Tidak bisa membatalkan lamaran dengan status ' . $application->status->getLabel()
            );
        }

        $application->update(['status' => $newStatus]);

        return redirect()->route('applications.index')
            ->with('success', 'Lamaran berhasil dibatalkan.');
    }
}
