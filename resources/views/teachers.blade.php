<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Direktori Guru - MTs Ibnu Sina</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-gray-900 antialiased">

    <nav class="bg-white shadow fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-blue-900 hover:text-blue-700 transition">
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="bg-blue-600 pt-32 pb-12 text-center text-white">
        <h1 class="text-4xl font-extrabold mb-2">Guru & Tenaga Pendidik</h1>
        <p class="text-blue-100 text-lg">Kenali pengajar terbaik kami lebih dekat</p>
    </div>

    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            
            @forelse($teachers as $teacher)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 flex flex-col h-full">
                <div class="h-64 overflow-hidden bg-gray-200 relative">
                    @if($teacher->photo)
                        <img src="{{ asset('storage/' . $teacher->photo) }}" class="w-full h-full object-cover object-top" alt="{{ $teacher->name }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                            <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                    @endif
                </div>

                <div class="p-6 flex flex-col flex-grow">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $teacher->name }}</h3>
                    <p class="text-blue-600 font-bold text-sm uppercase mb-3">{{ $teacher->position }}</p>
                    
                    <p class="text-gray-600 text-sm mb-4 flex-grow">
                        {{ \Illuminate\Support\Str::limit($teacher->bio ?? 'Belum ada biodata.', 80) }}
                    </p>

                    <a href="{{ route('teachers.show.public', $teacher->id) }}" class="inline-block text-center w-full bg-gray-800 text-white py-2 rounded-lg font-bold hover:bg-blue-600 transition">
                        Lihat Profil Lengkap
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada data guru.</p>
            </div>
            @endforelse

        </div>
    </section>

</body>
</html>