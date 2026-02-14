<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galeri Kegiatan - MTs Ibnu Sina</title>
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

    <div class="bg-gray-900 pt-32 pb-12 text-center text-white">
        <h1 class="text-4xl font-extrabold mb-2">Galeri Sekolah</h1>
        <p class="text-gray-400 text-lg">Arsip dokumentasi kegiatan MTs Ibnu Sina</p>
    </div>

    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($galleries as $gallery)
                <div class="relative group overflow-hidden rounded-xl shadow-md h-64 bg-gray-200">
                    <img src="{{ asset('storage/' . $gallery->image) }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-60"></div>
                    <div class="absolute bottom-0 left-0 p-4">
                        <p class="text-white font-bold text-sm drop-shadow-md">{{ $gallery->title }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <p class="text-gray-500 text-lg">Belum ada foto yang diupload.</p>
                </div>
            @endforelse
        </div>
    </section>

    <footer class="bg-white border-t py-8 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} MTs Ibnu Sina Cikalong.
    </footer>

</body>
</html>