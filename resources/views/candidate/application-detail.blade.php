<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lamaran - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    @include('candidate.partials.nav')

    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="mb-6">
            <a href="{{ route('candidate.applications') }}" class="text-blue-600 hover:text-blue-700">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Lamaran Saya
            </a>
        </div>

        <!-- Job Info Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">
                        {{ $application->jobListing->title }}
                    </h1>
                    <div class="flex items-center space-x-4 text-gray-600 mb-3">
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
                </div>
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
            </div>

            <div class="border-t pt-4">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Tanggal Melamar:</span>
                        <span class="font-medium text-gray-900 ml-2">
                            {{ $application->created_at->format('d F Y, H:i') }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-600">Update Terakhir:</span>
                        <span class="font-medium text-gray-900 ml-2">
                            {{ $application->updated_at->format('d F Y, H:i') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Application Timeline -->
        @if($application->interviews->count() > 0 || $application->notes->count() > 0)
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-history mr-2 text-blue-600"></i>Riwayat Proses
                </h2>

                <div class="space-y-4">
                    <!-- Interview Schedule -->
                    @foreach($application->interviews as $interview)
                        <div class="border-l-4 border-purple-600 pl-4 py-2">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h4 class="font-semibold text-gray-900">Interview Dijadwalkan</h4>
                                    <p class="text-sm text-gray-600 mt-1">
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ \Carbon\Carbon::parse($interview->scheduled_at)->format('d F Y, H:i') }}
                                    </p>
                                    @if($interview->location)
                                        <p class="text-sm text-gray-600">
                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                            {{ $interview->location }}
                                        </p>
                                    @endif
                                    @if($interview->notes)
                                        <p class="text-sm text-gray-700 mt-2">{{ $interview->notes }}</p>
                                    @endif
                                </div>
                                @php
                                    $interviewStatusColors = [
                                        'scheduled' => 'bg-blue-100 text-blue-800',
                                        'completed' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        'no_show' => 'bg-gray-100 text-gray-800',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $interviewStatusColors[$interview->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($interview->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach

                    <!-- Admin Notes -->
                    @foreach($application->notes as $note)
                        <div class="border-l-4 border-blue-600 pl-4 py-2">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900">Catatan dari {{ $note->author->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $note->created_at->diffForHumans() }}</p>
                                    <p class="text-sm text-gray-700 mt-2">{{ $note->content }}</p>
                                </div>
                                @if($note->is_visible_to_candidate)
                                    <span class="text-xs text-green-600">
                                        <i class="fas fa-eye"></i> Visible
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Screening Answers -->
        @if($application->screening_answers && count($application->screening_answers) > 0)
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-question-circle mr-2 text-blue-600"></i>Jawaban Screening
                </h2>
                <div class="space-y-4">
                    @foreach($application->screening_answers as $answer)
                        <div>
                            <h4 class="font-medium text-gray-900 mb-1">{{ $answer['question'] }}</h4>
                            <p class="text-gray-700 bg-gray-50 p-3 rounded-lg">{{ $answer['answer'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- CV Download -->
        @if($application->cv_file_path)
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-file-pdf mr-2 text-blue-600"></i>Dokumen Lamaran
                </h2>
                <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-file-pdf text-3xl text-red-600 mr-4"></i>
                        <div>
                            <h4 class="font-medium text-gray-900">CV Anda</h4>
                            <p class="text-sm text-gray-600">PDF • Uploaded {{ $application->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('files.download', $application->cvFile) }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        <i class="fas fa-download mr-2"></i>Download
                    </a>
                </div>
            </div>
        @endif

        <!-- Job Description -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi Pekerjaan</h2>
            <div class="prose max-w-none text-gray-700">
                {!! nl2br(e($application->jobListing->description)) !!}
            </div>

            @if($application->jobListing->requirements)
                <div class="mt-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Persyaratan:</h3>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($application->jobListing->requirements)) !!}
                    </div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
