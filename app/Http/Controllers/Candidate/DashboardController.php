<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Enums\ApplicationStatus;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show candidate dashboard with application overview.
     */
    public function index()
    {
        $user = auth()->user();

        // Ensure profile exists
        $profile = $user->candidateProfile()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        // Get all user's applications with job details
        $applications = Application::with('jobListing')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Statistics
        $stats = [
            'total' => Application::where('user_id', $user->id)->count(),
            'pending' => Application::where('user_id', $user->id)
                ->where('status', ApplicationStatus::PENDING->value)
                ->count(),
            'in_review' => Application::where('user_id', $user->id)
                ->whereIn('status', [
                    ApplicationStatus::SCREENING->value,
                    ApplicationStatus::INTERVIEW_SCHEDULED->value,
                    ApplicationStatus::INTERVIEW_DONE->value,
                ])
                ->count(),
            'accepted' => Application::where('user_id', $user->id)
                ->where('status', ApplicationStatus::ACCEPTED->value)
                ->count(),
            'rejected' => Application::where('user_id', $user->id)
                ->where('status', ApplicationStatus::REJECTED->value)
                ->count(),
        ];

        // Recent interviews
        $upcomingInterviews = DB::table('interviews')
            ->join('applications', 'interviews.application_id', '=', 'applications.id')
            ->join('job_listings', 'applications.job_listing_id', '=', 'job_listings.id')
            ->where('applications.user_id', $user->id)
            ->where('interviews.scheduled_at', '>', now())
            ->select(
                'interviews.*',
                'job_listings.title as job_title',
                'applications.id as application_id'
            )
            ->orderBy('interviews.scheduled_at', 'asc')
            ->limit(5)
            ->get();

        return view('candidate.dashboard', compact('profile', 'applications', 'stats', 'upcomingInterviews'));
    }

    /**
     * Show all applications (filtered view).
     */
    public function applications()
    {
        $user = auth()->user();

        $applications = Application::with('jobListing')
            ->where('user_id', $user->id)
            ->when(request('status'), function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $statuses = ApplicationStatus::cases();

        return view('candidate.applications', compact('applications', 'statuses'));
    }

    /**
     * Show single application detail.
     */
    public function showApplication(Application $application)
    {
        // Authorization: user can only view their own applications
        if ($application->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke lamaran ini.');
        }

        $application->load(['jobListing', 'interviews', 'notes.author']);

        return view('candidate.application-detail', compact('application'));
    }
}
