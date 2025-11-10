<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    @include('candidate.partials.nav')

    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Profil Saya</h1>
                <p class="text-gray-600 mt-1">Kelola informasi profil Anda</p>
            </div>
            <a href="{{ route('candidate.profile.edit') }}" 
               class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-edit mr-2"></i>Edit Profil
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Profile Completion -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-gray-900">Kelengkapan Profil</h3>
                <span class="text-2xl font-bold text-blue-600">{{ $profile->completion_percentage }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-blue-600 h-3 rounded-full transition-all" 
                     style="width: {{ $profile->completion_percentage }}%"></div>
            </div>
            @if($profile->completion_percentage < 100)
                <p class="text-sm text-gray-600 mt-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Lengkapi profil Anda untuk meningkatkan peluang diterima.
                </p>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Photo & Quick Info -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="text-center">
                        @if($profile->photo_path)
                            <img src="{{ route('candidate.profile.photo', $profile->id) }}" 
                                 alt="Foto Profil" 
                                 class="w-32 h-32 rounded-full mx-auto mb-4 object-cover border-4 border-blue-100">
                        @else
                            <div class="w-32 h-32 rounded-full mx-auto mb-4 bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-user text-5xl text-blue-600"></i>
                            </div>
                        @endif
                        
                        <h2 class="text-xl font-bold text-gray-900">{{ auth()->user()->name }}</h2>
                        <p class="text-gray-600">{{ auth()->user()->email }}</p>
                        
                        @if($profile->city)
                            <p class="text-sm text-gray-500 mt-2">
                                <i class="fas fa-map-marker-alt mr-1"></i>{{ $profile->city }}
                            </p>
                        @endif
                    </div>

                    @if($profile->bio)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="font-semibold text-gray-900 mb-2">Bio</h3>
                            <p class="text-sm text-gray-600">{{ $profile->bio }}</p>
                        </div>
                    @endif

                    <!-- Social Links -->
                    @if($profile->linkedin_url || $profile->portfolio_url)
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="font-semibold text-gray-900 mb-3">Link Sosial</h3>
                            @if($profile->linkedin_url)
                                <a href="{{ $profile->linkedin_url }}" target="_blank" 
                                   class="flex items-center text-blue-600 hover:text-blue-700 mb-2">
                                    <i class="fab fa-linkedin mr-2"></i>LinkedIn
                                    <i class="fas fa-external-link-alt ml-auto text-xs"></i>
                                </a>
                            @endif
                            @if($profile->portfolio_url)
                                <a href="{{ $profile->portfolio_url }}" target="_blank" 
                                   class="flex items-center text-blue-600 hover:text-blue-700">
                                    <i class="fas fa-globe mr-2"></i>Portfolio
                                    <i class="fas fa-external-link-alt ml-auto text-xs"></i>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column - Detailed Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Personal Information -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-user-circle mr-2 text-blue-600"></i>Informasi Pribadi
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Nomor Telepon</label>
                            <p class="text-gray-900">{{ $profile->phone ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Tanggal Lahir</label>
                            <p class="text-gray-900">
                                {{ $profile->date_of_birth ? $profile->date_of_birth->format('d F Y') : '-' }}
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Jenis Kelamin</label>
                            <p class="text-gray-900">
                                {{ $profile->gender ? ucfirst($profile->gender) : '-' }}
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Kode Pos</label>
                            <p class="text-gray-900">{{ $profile->postal_code ?? '-' }}</p>
                        </div>
                    </div>
                    @if($profile->address)
                        <div class="mt-4">
                            <label class="text-sm font-medium text-gray-600">Alamat Lengkap</label>
                            <p class="text-gray-900">{{ $profile->address }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $profile->city }}{{ $profile->province ? ', ' . $profile->province : '' }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Education -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>Pendidikan
                    </h3>
                    @if($profile->education_level)
                        <div class="border-l-4 border-blue-600 pl-4">
                            <h4 class="font-semibold text-gray-900">{{ $profile->education_level }}</h4>
                            <p class="text-gray-700">{{ $profile->institution ?? '-' }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $profile->major ?? '-' }}
                                @if($profile->graduation_year)
                                    • Lulus {{ $profile->graduation_year }}
                                @endif
                            </p>
                            @if($profile->gpa)
                                <p class="text-sm text-gray-600 mt-1">
                                    IPK: <span class="font-semibold">{{ number_format($profile->gpa, 2) }}</span>
                                </p>
                            @endif
                        </div>
                    @else
                        <p class="text-gray-500 italic">Belum ada data pendidikan</p>
                    @endif
                </div>

                <!-- Work Experience -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-briefcase mr-2 text-blue-600"></i>Pengalaman Kerja
                        @if($profile->total_experience_months > 0)
                            <span class="ml-auto text-sm font-normal text-gray-600">
                                Total: {{ $profile->experience_duration }}
                            </span>
                        @endif
                    </h3>
                    @if($profile->work_experience && count($profile->work_experience) > 0)
                        <div class="space-y-4">
                            @foreach($profile->work_experience as $exp)
                                <div class="border-l-4 border-blue-600 pl-4">
                                    <h4 class="font-semibold text-gray-900">{{ $exp['position'] }}</h4>
                                    <p class="text-gray-700">{{ $exp['company'] }}</p>
                                    <p class="text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($exp['start_date'])->format('M Y') }} - 
                                        {{ isset($exp['end_date']) ? \Carbon\Carbon::parse($exp['end_date'])->format('M Y') : 'Sekarang' }}
                                    </p>
                                    @if(!empty($exp['description']))
                                        <p class="text-sm text-gray-600 mt-2">{{ $exp['description'] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 italic">Belum ada pengalaman kerja</p>
                    @endif
                </div>

                <!-- Skills -->
                @if($profile->skills && count($profile->skills) > 0)
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-tools mr-2 text-blue-600"></i>Keahlian
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($profile->skills as $skill)
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                    {{ $skill }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Languages -->
                @if($profile->languages && count($profile->languages) > 0)
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-language mr-2 text-blue-600"></i>Bahasa
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($profile->languages as $lang)
                                <div class="flex items-center justify-between border border-gray-200 rounded-lg p-3">
                                    <span class="font-medium text-gray-900">{{ $lang['language'] }}</span>
                                    <span class="text-sm text-gray-600">{{ $lang['proficiency'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
