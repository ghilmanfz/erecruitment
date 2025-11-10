<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - E-Recruitment PT A</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8" x-data="otpForm()">
            <!-- Header -->
            <div class="text-center mb-6">
                <div class="mx-auto w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Masukkan Kode OTP</h1>
                <p class="text-gray-600 mt-2">
                    Kode telah dikirim ke<br>
                    <strong class="text-blue-600">{{ session('email') }}</strong>
                </p>
            </div>

            <!-- DEV MODE: Show OTP Code -->
            @if(session('dev_otp'))
                <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 px-4 py-3 rounded mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium">🔓 DEV MODE - Kode OTP Anda:</p>
                            <p class="text-3xl font-bold mt-2 tracking-widest">{{ session('dev_otp') }}</p>
                            <p class="text-xs mt-2 opacity-75">Email: {{ session('dev_otp_email') }}</p>
                        </div>
                    </div>
                    <p class="text-xs mt-3 border-t border-yellow-200 pt-2">
                        ⚠️ Kode ini muncul karena MAIL_MAILER=log. Di production, kode akan dikirim via email.
                    </p>
                </div>
            @endif

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="font-medium">{{ $errors->first() }}</p>
                    </div>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('otp.verify.submit') }}">
                @csrf
                <input type="hidden" name="email" value="{{ session('email') }}">

                <div class="mb-6">
                    <label for="otp" class="block text-sm font-medium text-gray-700 mb-2 text-center">
                        Kode OTP (6 Digit)
                    </label>
                    <input 
                        type="text" 
                        id="otp"
                        name="otp" 
                        required 
                        maxlength="6" 
                        pattern="[0-9]{6}"
                        autofocus
                        autocomplete="off"
                        class="w-full px-4 py-4 border-2 border-gray-300 rounded-lg text-center text-3xl font-mono tracking-[0.5em] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="0 0 0 0 0 0"
                        x-model="otp"
                        @input="otp = otp.replace(/\D/g, '')"
                    >
                    <p class="mt-2 text-xs text-center text-gray-500">Masukkan 6 digit angka yang dikirim ke email</p>
                </div>

                <!-- Countdown Timer -->
                <div class="text-center mb-6">
                    <p class="text-sm text-gray-600">
                        ⏱️ Kode berlaku selama: 
                        <span class="font-mono font-bold text-blue-600" x-text="formatTime(timeLeft)"></span>
                    </p>
                    <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                        <div 
                            class="h-2 rounded-full transition-all duration-1000"
                            :class="timeLeft > 60 ? 'bg-blue-600' : 'bg-red-600'"
                            :style="`width: ${(timeLeft / 300) * 100}%`"
                        ></div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500" x-show="timeLeft <= 0" x-cloak>
                        Kode OTP telah kedaluwarsa. Silakan kirim ulang kode.
                    </p>
                </div>

                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition transform hover:scale-[1.02] active:scale-[0.98]"
                    :disabled="timeLeft <= 0"
                    :class="{ 'opacity-50 cursor-not-allowed': timeLeft <= 0 }"
                >
                    <span x-show="timeLeft > 0">Verifikasi & Login</span>
                    <span x-show="timeLeft <= 0" x-cloak>Kode Kedaluwarsa</span>
                </button>
            </form>

            <!-- Resend Link -->
            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 text-sm font-medium transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali / Kirim Ulang Kode
                </a>
            </div>

            <!-- Footer Info -->
            <div class="mt-6 bg-yellow-50 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <div class="text-xs text-yellow-800">
                        <p class="font-semibold mb-1">Penting:</p>
                        <ul class="space-y-1">
                            <li>• Maksimal 5x percobaan verifikasi</li>
                            <li>• Periksa folder <strong>spam</strong> jika tidak menemukan email</li>
                            <li>• Jangan bagikan kode OTP ke siapa pun</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function otpForm() {
            return {
                otp: '',
                timeLeft: 300, // 5 minutes in seconds
                interval: null,

                init() {
                    this.interval = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                        } else {
                            clearInterval(this.interval);
                        }
                    }, 1000);
                },

                formatTime(seconds) {
                    const mins = Math.floor(seconds / 60);
                    const secs = seconds % 60;
                    return `${mins}:${secs.toString().padStart(2, '0')}`;
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</body>
</html>
