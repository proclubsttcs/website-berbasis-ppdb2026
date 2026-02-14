<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil {{ $teacher->name }} - MTs Ibnu Sina</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-gray-900 antialiased">

    <nav class="bg-white shadow fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('public.teachers') }}" class="flex items-center gap-2 font-bold text-lg text-blue-900 hover:text-blue-700 transition">
                        &larr; Kembali ke Daftar Guru
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="pt-24 pb-16 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row">
            
            <div class="md:w-1/3 bg-gray-100">
                @if($teacher->photo)
                    <img src="{{ asset('storage/' . $teacher->photo) }}" class="w-full h-full object-cover object-top min-h-[400px]" alt="{{ $teacher->name }}">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-200 min-h-[400px]">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                @endif
            </div>

            <div class="md:w-2/3 p-8 md:p-12">
                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                    {{ $teacher->position }}
                </span>
                
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-4 mb-2">
                    {{ $teacher->name }}
                </h1>
                
                @if($teacher->nip)
                    <p class="text-gray-500 font-mono mb-6">NIP. {{ $teacher->nip }}</p>
                @endif

                <div class="prose prose-blue max-w-none text-gray-700 leading-relaxed">
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Tentang Pengajar</h3>
                    @if($teacher->bio)
                        {!! nl2br(e($teacher->bio)) !!}
                    @else
                        <p class="text-gray-400 italic">Belum ada biodata lengkap yang ditambahkan.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <footer class="text-center text-gray-500 text-sm py-8">
        &copy; {{ date('Y') }} MTs Ibnu Sina Cikalong.
    </footer>

</body>
</html>