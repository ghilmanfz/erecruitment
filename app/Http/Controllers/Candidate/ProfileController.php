<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show the profile.
     */
    public function show()
    {
        $user = auth()->user();
        $profile = $user->candidateProfile()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        return view('candidate.profile.show', compact('profile'));
    }

    /**
     * Show the form for editing profile.
     */
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->candidateProfile()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        return view('candidate.profile.edit', compact('profile'));
    }

    /**
     * Update the profile.
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        $profile = $user->candidateProfile;

        $validated = $request->validate([
            // Personal Info
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[+]?[0-9]{10,15}$/'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'bio' => ['nullable', 'string', 'max:500'],
            
            // Address
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10', 'regex:/^[0-9]{5}$/'],
            
            // Education
            'education_level' => ['nullable', 'string', Rule::in(['SMA/SMK', 'D3', 'S1', 'S2', 'S3'])],
            'institution' => ['nullable', 'string', 'max:200'],
            'major' => ['nullable', 'string', 'max:200'],
            'graduation_year' => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 5)],
            'gpa' => ['nullable', 'numeric', 'min:0', 'max:4'],
            
            // Work Experience
            'work_experience' => ['nullable', 'array'],
            'work_experience.*.company' => ['required_with:work_experience', 'string', 'max:200'],
            'work_experience.*.position' => ['required_with:work_experience', 'string', 'max:200'],
            'work_experience.*.start_date' => ['required_with:work_experience', 'date'],
            'work_experience.*.end_date' => ['nullable', 'date', 'after:work_experience.*.start_date'],
            'work_experience.*.description' => ['nullable', 'string', 'max:1000'],
            
            // Skills & Languages
            'skills' => ['nullable', 'array'],
            'skills.*' => ['string', 'max:100'],
            'languages' => ['nullable', 'array'],
            'languages.*.language' => ['required_with:languages', 'string', 'max:100'],
            'languages.*.proficiency' => ['required_with:languages', 'string', Rule::in(['Basic', 'Intermediate', 'Fluent', 'Native'])],
            
            // Social Media
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            
            // Profile Photo
            'photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
        ], [
            'phone.regex' => 'Format nomor telepon tidak valid. Contoh: 081234567890 atau +6281234567890',
            'postal_code.regex' => 'Kode pos harus 5 digit angka.',
            'gpa.max' => 'IPK maksimal 4.00',
            'photo.max' => 'Ukuran foto maksimal 2MB',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($profile->photo_path) {
                Storage::disk('private')->delete($profile->photo_path);
            }

            $file = $request->file('photo');
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('profile-photos', $filename, 'private');
            $validated['photo_path'] = $path;
        }

        // Calculate total experience months
        if (!empty($validated['work_experience'])) {
            $totalMonths = 0;
            foreach ($validated['work_experience'] as $exp) {
                $start = new \DateTime($exp['start_date']);
                $end = !empty($exp['end_date']) ? new \DateTime($exp['end_date']) : new \DateTime();
                $interval = $start->diff($end);
                $totalMonths += ($interval->y * 12) + $interval->m;
            }
            $validated['total_experience_months'] = $totalMonths;
        }

        // Check if profile is complete
        $requiredFields = ['phone', 'date_of_birth', 'gender', 'address', 'city', 'education_level', 'institution'];
        $isComplete = true;
        foreach ($requiredFields as $field) {
            if (empty($validated[$field])) {
                $isComplete = false;
                break;
            }
        }
        $validated['is_complete'] = $isComplete;

        $profile->update($validated);

        return redirect()
            ->route('candidate.profile.show')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Delete profile photo.
     */
    public function deletePhoto()
    {
        $user = auth()->user();
        $profile = $user->candidateProfile;

        if ($profile && $profile->photo_path) {
            Storage::disk('private')->delete($profile->photo_path);
            $profile->update(['photo_path' => null]);
        }

        return redirect()
            ->route('candidate.profile.edit')
            ->with('success', 'Foto profil berhasil dihapus.');
    }
}
