<header class="flex justify-between items-center py-4 px-6 bg-white border-b border-gray-200 shadow-sm">
    <div class="flex items-center">
        
        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden mr-4 p-2 rounded-md hover:bg-gray-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">
            @if(Auth::user()->role == 'admin')
                Dashboard Admin
            @else
                Dashboard Siswa
            @endif
        </h1>
    </div>

    <div class="flex items-center gap-4">
        
        <div class="text-right hidden sm:block">
            <div class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</div>
            <div class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</div>
        </div>

        <div class="relative" x-data="{ dropdownOpen: false }">
            <button @click="dropdownOpen = !dropdownOpen" class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-lg shadow">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </button>

            <div x-show="dropdownOpen" @click.away="dropdownOpen = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 ring-1 ring-black ring-opacity-5" style="display: none;">
                <div class="px-4 py-2 border-b sm:hidden">
                    <div class="text-xs text-gray-500">Login sebagai:</div>
                    <div class="font-bold text-gray-800">{{ Auth::user()->name }}</div>
                </div>
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); this.closest('form').submit();" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 text-red-600">Log Out</a>
                </form>
            </div>
        </div>
    </div>
</header>