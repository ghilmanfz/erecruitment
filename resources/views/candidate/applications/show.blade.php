<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lamaran - E-Recruitment PT A</title>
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
                    <a href="{{ route('applications.index') }}" class="text-gray-600 hover:text-gray-800">
                        Lamaran Saya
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

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('applications.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Lamaran Saya
        </a>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-sm p-8">
            <div class="border-b pb-6 mb-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">
                            {{ $application->jobListing->title }}
                        </h1>
                        <p class="text-gray-600 mt-2">
                            {{ $application->jobListing->department }} • {{ $application->jobListing->location }}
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
            </div>

            <div class="space-y-6">
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Tanggal Lamaran</h3>
                    <p class="text-gray-600">{{ $application->created_at->format('d F Y, H:i') }}</p>
                </div>

                @if($application->cover_letter)
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Cover Letter</h3>
                        <p class="text-gray-600 whitespace-pre-line">{{ $application->cover_letter }}</p>
                    </div>
                @endif

                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">CV</h3>
                    <div class="flex items-center text-blue-600">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        {{ $application->cvFile->original_name }}
                        <span class="ml-2 text-gray-500 text-sm">({{ number_format($application->cvFile->size / 1024, 0) }} KB)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
