<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->title }} - MTs Ibnu Sina</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-gray-900 antialiased">

    <nav class="bg-white shadow fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-blue-900 hover:text-blue-700 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <article class="pt-24 pb-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-8">
                <span class="bg-blue-100 text-blue-800 text-sm font-bold px-4 py-1 rounded-full uppercase tracking-wide">
                    {{ $post->category }}
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 mt-4 leading-tight">
                    {{ $post->title }}
                </h1>
                <p class="text-gray-500 mt-4 text-sm font-medium">
                    Diposting pada {{ $post->created_at->format('d F Y') }}
                </p>
            </div>

            @if($post->image)
                <div class="rounded-2xl overflow-hidden shadow-xl mb-10 border-4 border-white">
                    <img src="{{ asset('storage/' . $post->image) }}" class="w-full object-cover max-h-[500px]" alt="{{ $post->title }}">
                </div>
            @endif

            <div class="prose prose-lg max-w-none bg-white p-8 md:p-12 rounded-2xl shadow-sm border border-gray-100 text-gray-700 leading-relaxed">
                {!! nl2br(e($post->content)) !!}
            </div>

            <div class="mt-10 border-t pt-10 text-center">
                <p class="text-gray-600 mb-4">Ingin membaca berita lainnya?</p>
                <a href="{{ route('home') }}#berita" class="inline-block bg-gray-900 text-white px-8 py-3 rounded-full font-bold hover:bg-gray-700 transition transform hover:-translate-y-1">
                    Lihat Arsip Berita
                </a>
            </div>

        </div>
    </article>

    <footer class="bg-white border-t py-8 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} MTs Ibnu Sina Cikalong.
    </footer>

</body>
</html>