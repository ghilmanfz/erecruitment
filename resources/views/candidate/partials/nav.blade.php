<nav class="bg-white shadow-sm mb-8">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center space-x-8">
                <a href="{{ route('candidate.dashboard') }}" class="text-xl font-bold text-blue-600">
                    {{ config('app.name') }}
                </a>
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('candidate.dashboard') }}" 
                       class="text-gray-700 hover:text-blue-600 {{ request()->routeIs('candidate.dashboard') ? 'font-semibold text-blue-600' : '' }}">
                        <i class="fas fa-home mr-1"></i>Dashboard
                    </a>
                    <a href="{{ route('candidate.profile.show') }}" 
                       class="text-gray-700 hover:text-blue-600 {{ request()->routeIs('candidate.profile.*') ? 'font-semibold text-blue-600' : '' }}">
                        <i class="fas fa-user mr-1"></i>Profil
                    </a>
                    <a href="{{ route('jobs.index') }}" 
                       class="text-gray-700 hover:text-blue-600 {{ request()->routeIs('jobs.*') ? 'font-semibold text-blue-600' : '' }}">
                        <i class="fas fa-briefcase mr-1"></i>Lowongan
                    </a>
                    <a href="{{ route('candidate.applications') }}" 
                       class="text-gray-700 hover:text-blue-600 {{ request()->routeIs('candidate.application*') ? 'font-semibold text-blue-600' : '' }}">
                        <i class="fas fa-file-alt mr-1"></i>Lamaran Saya
                    </a>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-gray-700 hidden md:block">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-700 hover:text-red-600">
                        <i class="fas fa-sign-out-alt mr-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
