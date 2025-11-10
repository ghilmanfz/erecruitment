<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lamaran Saya - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    @include('candidate.partials.nav')

    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Lamaran Saya</h1>
            <p class="text-gray-600 mt-1">Semua lamaran pekerjaan yang pernah Anda kirim</p>
        </div>

        <!-- Filter by Status -->
        <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-sm font-medium text-gray-700">Filter:</span>
                <a href="{{ route('candidate.applications') }}" 
                   class="px-4 py-2 rounded-lg text-sm {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Semua
                </a>
                @foreach($statuses as $status)
                    @php
                        $labels = [
                            'pending' => 'Menunggu Review',
                            'screening' => 'Dalam Peninjauan',
                            'interview_scheduled' => 'Interview Terjadwal',
                            'interview_done' => 'Interview Selesai',
                            'accepted' => 'Diterima',
                            'rejected' => 'Ditolak',
                            'withdrawn' => 'Dibatalkan',
                        ];
                    @endphp
                    <a href="{{ route('candidate.applications', ['status' => $status->value]) }}" 
                       class="px-4 py-2 rounded-lg text-sm {{ request('status') === $status->value ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ $labels[$status->value] ?? ucfirst($status->value) }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Applications List -->
        @if($applications->count() > 0)
            <div class="space-y-4">
                @foreach($applications as $application)
                    <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                    {{ $application->jobListing->title }}
                                </h3>
                                <div class="flex items-center space-x-4 text-sm text-gray-600 mb-3">
                                    <span>
                                        <i class="fas fa-building mr-1"></i>
                                        {{ $application->jobListing->company_name }}
                                    </span>
                                    <span>
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        {{ $application->jobListing->location }}
                                    </span>
                                    <span>
                                        <i class="fas fa-briefcase mr-1"></i>
                                        {{ $application->jobListing->job_type->label() }}
                                    </span>
                                </div>
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    <span>
                                        <i class="fas fa-calendar mr-1"></i>
                                        Dilamar: {{ $application->created_at->format('d M Y') }}
                                    </span>
                                    <span>
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ $application->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                            <div class="ml-6 flex flex-col items-end space-y-2">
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
                                <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusColors[$application->status->value] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $statusLabels[$application->status->value] ?? $application->status->label() }}
                                </span>
                                <a href="{{ route('candidate.application.show', $application) }}" 
                                   class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                                    Lihat Detail →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $applications->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada lamaran</h3>
                <p class="text-gray-600 mb-6">Anda belum melamar pekerjaan apapun</p>
                <a href="{{ route('jobs.index') }}" 
                   class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                    <i class="fas fa-search mr-2"></i>Cari Lowongan
                </a>
            </div>
        @endif
    </div>
</body>
</html>
