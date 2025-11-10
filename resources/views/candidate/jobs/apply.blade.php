<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lamar Pekerjaan - E-Recruitment PT A</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Include Candidate Navigation -->
    @include('candidate.partials.nav')

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('jobs.show', $jobListing->slug) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>

        <div class="bg-white rounded-lg shadow-sm p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Lamar Pekerjaan</h1>
            <p class="text-gray-600 mb-6">{{ $jobListing->title }}</p>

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

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('jobs.apply.submit', $jobListing->slug) }}" enctype="multipart/form-data">
                @csrf

                <div class="space-y-6">
                    <!-- Cover Letter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Cover Letter (Opsional)
                        </label>
                        <textarea 
                            name="cover_letter" 
                            rows="6"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Ceritakan mengapa Anda tertarik dengan posisi ini..."
                        >{{ old('cover_letter') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Maksimal 2000 karakter</p>
                    </div>

                    <!-- CV Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Upload CV <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="file" 
                            name="cv_file"
                            accept=".pdf"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                        <p class="mt-1 text-xs text-gray-500">Format PDF, maksimal 5MB</p>
                    </div>

                    <!-- Screening Questions (if any) -->
                    @php
                        $screeningQuestions = is_array($jobListing->screening_questions) 
                            ? $jobListing->screening_questions 
                            : json_decode($jobListing->screening_questions ?? '[]', true);
                    @endphp
                    
                    @if(!empty($screeningQuestions))
                        <div class="border-t pt-6">
                            <h3 class="font-semibold text-gray-800 mb-4">Pertanyaan Screening</h3>
                            @foreach($screeningQuestions as $index => $question)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ $index + 1 }}. {{ $question }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="hidden" name="screening_answers[{{ $index }}][question]" value="{{ $question }}">
                                    <textarea 
                                        name="screening_answers[{{ $index }}][answer]"
                                        rows="3"
                                        required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        placeholder="Jawaban Anda..."
                                    >{{ old("screening_answers.$index.answer") }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <div class="flex items-center justify-between pt-6 border-t">
                        <a href="{{ route('jobs.show', $jobListing->slug) }}" class="text-gray-600 hover:text-gray-800">
                            Batal
                        </a>
                        <button 
                            type="submit"
                            id="submitBtn"
                            onclick="this.disabled=true; this.innerHTML='<i class=\'fas fa-spinner fa-spin mr-2\'></i>Mengirim...'; this.form.submit();"
                            class="bg-blue-600 text-white font-semibold px-8 py-3 rounded-lg hover:bg-blue-700 transition disabled:bg-gray-400 disabled:cursor-not-allowed">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Lamaran
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-6 bg-blue-50 rounded-lg p-4">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <div class="text-sm text-blue-800">
                    <p class="font-semibold mb-1">Tips Melamar:</p>
                    <ul class="space-y-1">
                        <li>• Pastikan CV Anda terbaru dan relevan</li>
                        <li>• Jawab pertanyaan screening dengan jujur dan detail</li>
                        <li>• Periksa kembali sebelum mengirim</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
