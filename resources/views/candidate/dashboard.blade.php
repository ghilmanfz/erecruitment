<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    @include('candidate.partials.nav')

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Welcome Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-600 mt-1">Selamat datang kembali, {{ auth()->user()->name }}!</p>
        </div>

        <!-- Profile Completion Alert -->
        @if($profile->completion_percentage < 60)
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded-lg mb-6 flex items-start">
                <i class="fas fa-exclamation-triangle mt-1 mr-3"></i>
                <div>
                    <strong>Profil belum lengkap ({{ $profile->completion_percentage }}%)</strong>
                    <p class="text-sm mt-1">Lengkapi profil Anda minimal 60% untuk dapat melamar pekerjaan.</p>
                    <a href="{{ route('candidate.profile.edit') }}" class="text-yellow-900 font-semibold underline hover:no-underline">
                        Lengkapi Profil Sekarang →
                    </a>
                </div>
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Lamaran</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total'] }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <i class="fas fa-file-alt text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Pending</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $stats['pending'] }}</p>
                    </div>
                    <div class="bg-yellow-100 rounded-full p-3">
                        <i class="fas fa-clock text-2xl text-yellow-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">In Review</p>
                        <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['in_review'] }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <i class="fas fa-search text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Diterima</p>
                        <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['accepted'] }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <i class="fas fa-check-circle text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Ditolak</p>
                        <p class="text-3xl font-bold text-red-600 mt-1">{{ $stats['rejected'] }}</p>
                    </div>
                    <div class="bg-red-100 rounded-full p-3">
                        <i class="fas fa-times-circle text-2xl text-red-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Recent Applications -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-900">Lamaran Terbaru</h2>
                        <a href="{{ route('candidate.applications') }}" class="text-blue-600 hover:text-blue-700 text-sm">
                            Lihat Semua →
                        </a>
                    </div>

                    @if($applications->count() > 0)
                        <div class="space-y-4">
                            @foreach($applications as $application)
                                <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900">
                                                {{ $application->jobListing->title }}
                                            </h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                {{ $application->jobListing->company_name }}
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                <i class="fas fa-calendar mr-1"></i>
                                                Dilamar: {{ $application->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                        <div class="ml-4">
                                            @php
                                                $statusColors = [
                                                    'pending' => 'bg-gray-100 text-gray-800',
                                                    'screening' => 'bg-yellow-100 text-yellow-800',
                                                    'interview_scheduled' => 'bg-blue-100 text-blue-800',
                                                    'interview_done' => 'bg-purple-100 text-purple-800',
                                                    'accepted' => 'bg-green-100 text-green-800',
                                                    'rejected' => 'bg-red-100 text-red-800',
                                                    'withdrawn' => 'bg-gray-100 text-gray-800',
                                                ];
                                                $statusLabels = [
                                                    'pending' => 'Menunggu Review',
                                                    'screening' => 'Dalam Peninjauan',
                                                    'interview_scheduled' => 'Interview Terjadwal',
                                                    'interview_done' => 'Interview Selesai',
                                                    'accepted' => 'Diterima',
                                                    'rejected' => 'Ditolak',
                                                    'withdrawn' => 'Dibatalkan',
                                                ];
                                            @endphp
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$application->status->value] ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ $statusLabels[$application->status->value] ?? $application->status->label() }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mt-3 flex items-center justify-between">
                                        <div class="flex items-center space-x-4 text-xs text-gray-600">
                                            <span>
                                                <i class="fas fa-map-marker-alt mr-1"></i>
                                                {{ $application->jobListing->location }}
                                            </span>
                                            <span>
                                                <i class="fas fa-briefcase mr-1"></i>
                                                {{ $application->jobListing->job_type->label() }}
                                            </span>
                                        </div>
                                        <a href="{{ route('candidate.application.show', $application) }}" 
                                           class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                            Detail →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $applications->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500 mb-4">Anda belum melamar pekerjaan apapun</p>
                            <a href="{{ route('jobs.index') }}" 
                               class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                                Cari Lowongan
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column - Upcoming Interviews & Quick Actions -->
            <div class="space-y-6">
                <!-- Upcoming Interviews -->
                @if($upcomingInterviews->count() > 0)
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-calendar-check mr-2 text-blue-600"></i>
                            Interview Mendatang
                        </h2>
                        <div class="space-y-3">
                            @foreach($upcomingInterviews as $interview)
                                <div class="border-l-4 border-blue-600 pl-4 py-2">
                                    <h4 class="font-semibold text-gray-900">{{ $interview->job_title }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ \Carbon\Carbon::parse($interview->scheduled_at)->format('d M Y, H:i') }}
                                    </p>
                                    @if($interview->location)
                                        <p class="text-sm text-gray-600">
                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                            {{ $interview->location }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
                    <div class="space-y-3">
                        <a href="{{ route('candidate.profile.edit') }}" 
                           class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition">
                            <span class="flex items-center text-gray-700">
                                <i class="fas fa-user-edit mr-3 text-blue-600"></i>
                                Edit Profil
                            </span>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>
                        <a href="{{ route('jobs.index') }}" 
                           class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition">
                            <span class="flex items-center text-gray-700">
                                <i class="fas fa-search mr-3 text-blue-600"></i>
                                Cari Lowongan
                            </span>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>
                        <a href="{{ route('candidate.applications') }}" 
                           class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition">
                            <span class="flex items-center text-gray-700">
                                <i class="fas fa-file-alt mr-3 text-blue-600"></i>
                                Lamaran Saya
                            </span>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </a>
                    </div>
                </div>

                <!-- Profile Completion -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-sm p-6 text-white">
                    <h3 class="font-semibold mb-2">Kelengkapan Profil</h3>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-3xl font-bold">{{ $profile->completion_percentage }}%</span>
                        @if($profile->is_complete)
                            <i class="fas fa-check-circle text-2xl"></i>
                        @else
                            <i class="fas fa-info-circle text-2xl"></i>
                        @endif
                    </div>
                    <div class="w-full bg-blue-800 rounded-full h-2 mb-3">
                        <div class="bg-white h-2 rounded-full transition-all" 
                             style="width: {{ $profile->completion_percentage }}%"></div>
                    </div>
                    @if(!$profile->is_complete)
                        <p class="text-sm opacity-90 mb-3">
                            Lengkapi profil untuk meningkatkan peluang diterima!
                        </p>
                        <a href="{{ route('candidate.profile.edit') }}" 
                           class="inline-block bg-white text-blue-600 px-4 py-2 rounded-lg font-semibold hover:bg-blue-50 transition text-sm">
                            Lengkapi Profil
                        </a>
                    @else
                        <p class="text-sm opacity-90">
                            ✓ Profil Anda sudah lengkap!
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
