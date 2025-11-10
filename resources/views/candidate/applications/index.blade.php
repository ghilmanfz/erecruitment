<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lamaran Saya - E-Recruitment PT A</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('jobs.index') }}" class="text-xl font-bold text-gray-800">
                        E-Recruitment PT A
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('jobs.index') }}" class="text-gray-600 hover:text-gray-800">
                        Lowongan
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Lamaran Saya</h1>

        @if($applications->count() > 0)
            <div class="space-y-4">
                @foreach($applications as $application)
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">
                                    {{ $application->jobListing->title }}
                                </h3>
                                <p class="text-gray-600 mt-1">
                                    {{ $application->jobListing->department }} • {{ $application->jobListing->location }}
                                </p>
                                <p class="text-sm text-gray-500 mt-2">
                                    Dilamar: {{ $application->created_at->format('d F Y, H:i') }}
                                </p>
                            </div>
                            <span class="px-3 py-1 text-sm font-semibold rounded-full 
                                {{ $application->status->getColor() === 'success' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $application->status->getColor() === 'warning' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $application->status->getColor() === 'danger' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $application->status->getColor() === 'info' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $application->status->getColor() === 'gray' ? 'bg-gray-100 text-gray-800' : '' }}">
                                {{ $application->status->getLabel() }}
                            </span>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('applications.show', $application->id) }}" 
                               class="text-blue-600 hover:underline text-sm">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $applications->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-2 text-lg font-medium text-gray-900">Belum ada lamaran</h3>
                <p class="mt-1 text-sm text-gray-500">Mulai melamar pekerjaan impian Anda.</p>
                <div class="mt-6">
                    <a href="{{ route('jobs.index') }}" 
                       class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        Lihat Lowongan
                    </a>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
