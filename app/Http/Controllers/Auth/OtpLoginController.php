<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Domain\Auth\Services\OtpService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class OtpLoginController extends Controller
{
    public function __construct(protected OtpService $otpService)
    {
    }

    /**
     * Show form request OTP
     */
    public function showRequestForm()
    {
        return view('auth.request-otp');
    }

    /**
     * Request OTP (rate limited: 3x/5 menit per email)
     */
    public function requestOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|max:255']);

        // Rate limiting per email
        $emailKey = 'otp-request:' . $request->email;
        if (RateLimiter::tooManyAttempts($emailKey, 3)) {
            $seconds = RateLimiter::availableIn($emailKey);
            return back()->withErrors([
                'email' => "Terlalu banyak permintaan. Coba lagi dalam {$seconds} detik."
            ])->withInput();
        }
        
        // Rate limiting per IP (prevent abuse)
        $ipKey = 'otp-request-ip:' . $request->ip();
        if (RateLimiter::tooManyAttempts($ipKey, 10)) {
            $seconds = RateLimiter::availableIn($ipKey);
            return back()->withErrors([
                'email' => "Terlalu banyak permintaan dari IP ini. Coba lagi dalam " . ceil($seconds / 60) . " menit."
            ])->withInput();
        }

        RateLimiter::hit($emailKey, 300); // 5 menit
        RateLimiter::hit($ipKey, 600); // 10 menit

        // Generate & send OTP
        $otp = $this->otpService->generate($request->email);
        $this->otpService->send($request->email, $otp);

        return redirect()->route('otp.verify')
            ->with('email', $request->email)
            ->with('success', 'Kode OTP telah dikirim ke email Anda. Periksa inbox/spam.');
    }

    /**
     * Show form verify OTP
     */
    public function showVerifyForm()
    {
        if (!session('email')) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp');
    }

    /**
     * Verify OTP & login
     */
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $isValid = $this->otpService->verify($request->email, $request->otp);

        if (!$isValid) {
            return back()->withErrors([
                'otp' => 'Kode OTP salah atau sudah kedaluwarsa.'
            ])->withInput();
        }

        // Login user (cari atau buat jika belum ada)
        $user = User::firstOrCreate(
            ['email' => $request->email],
            [
                'name' => explode('@', $request->email)[0],
                'role' => 'candidate',
                'email_verified_at' => now(),
            ]
        );

        // Create candidate profile if not exists
        $user->candidateProfile()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        Auth::login($user, true); // remember = true

        return redirect()->intended(route('candidate.dashboard'))
            ->with('success', 'Login berhasil! Selamat datang.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah logout.');
    }
}
