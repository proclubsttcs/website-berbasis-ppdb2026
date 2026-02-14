<div :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'" class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto transition duration-300 transform bg-white border-r border-gray-200 lg:translate-x-0 lg:static lg:inset-0">
    
    <div class="flex items-center justify-center h-16 border-b border-gray-100 bg-white">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <x-application-logo class="block h-8 w-auto fill-current text-blue-600" />
            <span class="font-bold text-xl tracking-wider text-blue-900">IBNU SINA</span>
        </a>
    </div>

    <div class="py-4">
        <ul class="flex flex-col space-y-1">
            
            <li class="px-5 mb-2"><div class="text-xs font-bold tracking-wide text-gray-400 uppercase">Menu Utama</div></li>
            
            <li>
                <a href="{{ route('dashboard') }}" class="relative flex flex-row items-center h-11 focus:outline-none hover:bg-blue-50 text-gray-600 hover:text-blue-800 border-l-4 border-transparent hover:border-blue-500 pr-6 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-800 border-blue-500 font-bold' : '' }}">
                    <span class="inline-flex justify-center items-center ml-4"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg></span>
                    <span class="ml-2 text-sm tracking-wide truncate">Dashboard</span>
                </a>
            </li>

            @if(Auth::user()->role == 'admin')
            <li class="px-5 mt-4 mb-2"><div class="text-xs font-bold tracking-wide text-gray-400 uppercase">Admin</div></li>
            <li><a href="{{ route('teachers.index') }}" class="relative flex flex-row items-center h-11 hover:bg-blue-50 text-gray-600 hover:text-blue-800 border-l-4 border-transparent hover:border-blue-500 pr-6 {{ request()->routeIs('teachers.*') ? 'bg-blue-50 text-blue-800 border-blue-500 font-bold' : '' }}"><span class="ml-4 mr-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></span><span class="text-sm truncate">Data Guru</span></a></li>
            <li><a href="{{ route('posts.index') }}" class="relative flex flex-row items-center h-11 hover:bg-blue-50 text-gray-600 hover:text-blue-800 border-l-4 border-transparent hover:border-blue-500 pr-6 {{ request()->routeIs('posts.*') ? 'bg-blue-50 text-blue-800 border-blue-500 font-bold' : '' }}"><span class="ml-4 mr-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg></span><span class="text-sm truncate">Berita</span></a></li>
            <li><a href="{{ route('galleries.index') }}" class="relative flex flex-row items-center h-11 hover:bg-blue-50 text-gray-600 hover:text-blue-800 border-l-4 border-transparent hover:border-blue-500 pr-6 {{ request()->routeIs('galleries.*') ? 'bg-blue-50 text-blue-800 border-blue-500 font-bold' : '' }}"><span class="ml-4 mr-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></span><span class="text-sm truncate">Galeri</span></a></li>
            <li><a href="{{ route('admin.ppdb.index') }}" class="relative flex flex-row items-center h-11 hover:bg-blue-50 text-gray-600 hover:text-blue-800 border-l-4 border-transparent hover:border-blue-500 pr-6 {{ request()->routeIs('admin.ppdb.*') ? 'bg-blue-50 text-blue-800 border-blue-500 font-bold' : '' }}"><span class="ml-4 mr-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg></span><span class="text-sm truncate">Kelola PPDB</span></a></li>
            @endif

            @if(Auth::user()->role == 'siswa')
            <li class="px-5 mt-4 mb-2"><div class="text-xs font-bold tracking-wide text-gray-400 uppercase">Siswa</div></li>
            <li>
                <a href="{{ route('siswa.dashboard') }}" class="relative flex flex-row items-center h-11 hover:bg-blue-50 text-gray-600 hover:text-blue-800 border-l-4 border-transparent hover:border-blue-500 pr-6 {{ request()->routeIs('siswa.*') ? 'bg-blue-50 text-blue-800 border-blue-500 font-bold' : '' }}">
                    <span class="inline-flex justify-center items-center ml-4"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></span>
                    <span class="ml-2 text-sm tracking-wide truncate">PPDB Saya</span>
                </a>
            </li>
            @endif

            <li class="px-5 mt-8 mb-2"><div class="text-xs font-bold tracking-wide text-gray-400 uppercase">Akun</div></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="relative flex flex-row items-center h-11 hover:bg-red-50 text-gray-600 hover:text-red-800 border-l-4 border-transparent hover:border-red-500 pr-6">
                        <span class="inline-flex justify-center items-center ml-4"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg></span>
                        <span class="ml-2 text-sm tracking-wide truncate">Keluar</span>
                    </a>
                </form>
            </li>
        </ul>
    </div>
</div>