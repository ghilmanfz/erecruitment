<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $jobListing->title }} - E-Recruitment PT A</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('jobs.index') }}" class="text-xl font-bold text-gray-800">
                        E-Recruitment PT A
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('applications.index') }}" class="text-gray-600 hover:text-gray-800">
                            Lamaran Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Back Button -->
        <a href="{{ route('jobs.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Lowongan
        </a>

        <!-- Messages -->
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        <!-- Job Detail Card -->
        <div class="bg-white rounded-lg shadow-sm p-8">
            <!-- Header -->
            <div class="border-b pb-6 mb-6">
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">
                            {{ $jobListing->title }}
                        </h1>
                        <div class="flex flex-wrap gap-2 mt-3">
                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ ucfirst($jobListing->job_type->value) }}
                            </span>
                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">
                                {{ $jobListing->department }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                    <div class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>{{ $jobListing->location }}</span>
                    </div>
                    @if($jobListing->salary_min && $jobListing->salary_max)
                        <div class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Rp {{ number_format($jobListing->salary_min / 1000000, 0) }}-{{ number_format($jobListing->salary_max / 1000000, 0) }} juta/bulan</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="prose max-w-none mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Deskripsi Pekerjaan</h2>
                <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $jobListing->description }}
                </div>
            </div>

            <!-- Apply Button -->
            <div class="border-t pt-6">
                @if($hasApplied)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                        <p class="text-yellow-800 font-semibold">
                            ✅ Anda sudah melamar posisi ini
                        </p>
                        <a href="{{ route('applications.index') }}" class="text-blue-600 hover:underline text-sm mt-2 inline-block">
                            Lihat Status Lamaran →
                        </a>
                    </div>
                @else
                    @auth
                        <a href="{{ route('jobs.apply', $jobListing->slug) }}" 
                           class="block w-full bg-blue-600 text-white text-center font-semibold py-4 rounded-lg hover:bg-blue-700 transition">
                            📄 Lamar Sekarang
                        </a>
                    @else
                        <div class="text-center">
                            <p class="text-gray-600 mb-4">Anda harus login terlebih dahulu untuk melamar</p>
                            <a href="{{ route('login') }}" 
                               class="inline-block bg-blue-600 text-white font-semibold px-8 py-3 rounded-lg hover:bg-blue-700 transition">
                                Login dengan OTP
                            </a>
                        </div>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</body>
</html>
