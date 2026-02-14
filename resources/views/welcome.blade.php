<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTs Ibnu Sina - Berakhlak & Berprestasi</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    {{-- AOS Animation Library --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-white">

    {{-- 
        ============================================
        NAVBAR MODERN - BRANDING HIJAU
        ============================================
        - Sticky dengan backdrop blur
        - Background berubah saat scroll
        - Dropdown smooth dengan hover effect
        - Mobile hamburger responsive
        - Hover underline animasi kuning
    --}}
    <nav id="navbar" class="fixed w-full z-50 top-0 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                {{-- Logo Section dengan Dual Logo --}}
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 flex-shrink-0">
                        <img src="{{ asset('img/mts.png') }}" 
                             alt="Logo MTs Ibnu Sina" 
                             class="w-full h-full object-contain">
                    </div>
                    <div class="hidden sm:block">
                        <h1 class="font-bold text-xl text-green-800 leading-tight">MTs Ibnu Sina</h1>
                        <p class="text-xs text-gray-600 tracking-wider">Cikalong Wetan</p>
                    </div>
                </div>

                {{-- Desktop Menu --}}
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="#beranda" class="nav-link px-4 py-2 text-gray-700 hover:text-green-700 font-medium rounded-lg hover:bg-green-50 transition-all duration-200 relative group">
                        Beranda
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-yellow-600 group-hover:w-full transition-all duration-300"></span>
                    </a>

                    {{-- Dropdown Profil --}}
                    <div class="relative group">
                        <button class="nav-link px-4 py-2 text-gray-700 hover:text-green-700 font-medium rounded-lg hover:bg-green-50 transition-all duration-200 flex items-center gap-1">
                            Profil
                            <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-2 border border-gray-100">
                            <div class="py-2">
                                <a href="#sejarah" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                                    📜 Sejarah Sekolah
                                </a>
                                <a href="#visi-misi" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                                    🎯 Visi & Misi
                                </a>
                                <a href="#struktur" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                                    🏢 Struktur Organisasi
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="#program" class="nav-link px-4 py-2 text-gray-700 hover:text-green-700 font-medium rounded-lg hover:bg-green-50 transition-all duration-200 relative group">
                        Program
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-yellow-600 group-hover:w-full transition-all duration-300"></span>
                    </a>

                    <a href="#guru" class="nav-link px-4 py-2 text-gray-700 hover:text-green-700 font-medium rounded-lg hover:bg-green-50 transition-all duration-200 relative group">
                        Guru
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-yellow-600 group-hover:w-full transition-all duration-300"></span>
                    </a>

                    <a href="#fasilitas" class="nav-link px-4 py-2 text-gray-700 hover:text-green-700 font-medium rounded-lg hover:bg-green-50 transition-all duration-200 relative group">
                        Fasilitas
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-yellow-600 group-hover:w-full transition-all duration-300"></span>
                    </a>

                    <a href="#galeri" class="nav-link px-4 py-2 text-gray-700 hover:text-green-700 font-medium rounded-lg hover:bg-green-50 transition-all duration-200 relative group">
                        Galeri
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-yellow-600 group-hover:w-full transition-all duration-300"></span>
                    </a>

                    <a href="#berita" class="nav-link px-4 py-2 text-gray-700 hover:text-green-700 font-medium rounded-lg hover:bg-green-50 transition-all duration-200 relative group">
                        Berita
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-yellow-600 group-hover:w-full transition-all duration-300"></span>
                    </a>

                    {{-- Dropdown Calon Siswa (termasuk Login) --}}
                    <div class="relative group">
                        <button class="nav-link px-4 py-2 text-gray-700 hover:text-green-700 font-medium rounded-lg hover:bg-green-50 transition-all duration-200 flex items-center gap-1">
                            Calon Siswa
                            <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-2 border border-gray-100">
                            <div class="py-2">
                                <a href="#syarat" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                                    📋 Syarat Pendaftaran
                                </a>
                                <a href="#pendaftaran" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                                    📝 Pendaftaran Online
                                </a>
                                <a href="#ppdb" class="block px-4 py-3 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors border-t border-gray-100">
                                    🔐 Login Siswa
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="#kontak" class="nav-link px-4 py-2 text-gray-700 hover:text-green-700 font-medium rounded-lg hover:bg-green-50 transition-all duration-200 relative group">
                        Kontak
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-yellow-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                </div>

                {{-- Auth Button Desktop (hanya untuk admin) --}}
                <div class="hidden lg:flex items-center gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-gradient-to-r from-green-700 to-green-800 text-white px-6 py-2.5 rounded-full font-semibold hover:from-green-800 hover:to-green-900 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                Dashboard Admin
                            </a>
                        @endauth
                    @endif
                </div>

                {{-- Mobile Menu Button --}}
                <button id="mobile-menu-button" class="lg:hidden p-2 rounded-lg text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="lg:hidden hidden bg-white border-t border-gray-100 shadow-lg">
            <div class="px-4 py-3 space-y-1 max-h-[calc(100vh-5rem)] overflow-y-auto">
                <a href="#beranda" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
                    Beranda
                </a>

                {{-- Mobile Dropdown Profil --}}
                <div class="mobile-dropdown">
                    <button class="mobile-dropdown-btn w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
                        <span>Profil</span>
                        <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mobile-dropdown-content hidden pl-4 space-y-1 mt-1">
                        <a href="#sejarah" class="block px-4 py-2.5 text-sm text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors">
                            📜 Sejarah Sekolah
                        </a>
                        <a href="#visi-misi" class="block px-4 py-2.5 text-sm text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors">
                            🎯 Visi & Misi
                        </a>
                        <a href="#struktur" class="block px-4 py-2.5 text-sm text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors">
                            🏢 Struktur Organisasi
                        </a>
                    </div>
                </div>

                <a href="#program" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
                    Program
                </a>

                <a href="#guru" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
                    Guru
                </a>

                <a href="#fasilitas" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
                    Fasilitas
                </a>

                <a href="#galeri" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
                    Galeri
                </a>

                <a href="#berita" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
                    Berita
                </a>

                {{-- Mobile Dropdown Calon Siswa --}}
                <div class="mobile-dropdown">
                    <button class="mobile-dropdown-btn w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
                        <span>Calon Siswa</span>
                        <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mobile-dropdown-content hidden pl-4 space-y-1 mt-1">
                        <a href="#syarat" class="block px-4 py-2.5 text-sm text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors">
                            📋 Syarat Pendaftaran
                        </a>
                        <a href="#pendaftaran" class="block px-4 py-2.5 text-sm text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors">
                            📝 Pendaftaran Online
                        </a>
                        <a href="#ppdb" class="block px-4 py-2.5 text-sm text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors border-t border-gray-100">
                            🔐 Login Siswa
                        </a>
                    </div>
                </div>

                <a href="#kontak" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg transition-colors font-medium">
                    Kontak
                </a>

                {{-- Mobile Auth Button --}}
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="block mt-4 bg-gradient-to-r from-green-700 to-green-800 text-white px-6 py-3 rounded-lg font-semibold text-center hover:from-green-800 hover:to-green-900 transition-all duration-200 shadow-lg">
                            Dashboard Admin
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    {{-- 
        ============================================
        HERO SECTION - RESPONSIVE & MODERN
        ============================================
        - Min height yang aman untuk mobile (tidak terpotong)
        - Flex column di mobile, row di desktop
        - Animasi fade dan slide saat load
        - Gradient hijau subtle
        - CTA button modern dengan hover effect
    --}}
    <section id="beranda"
        class="relative pt-24 pb-16 md:pt-32 md:pb-20 min-h-[calc(100vh-4rem)] md:min-h-screen flex items-center overflow-hidden bg-gradient-to-br from-green-50 via-white to-yellow-50"
        data-aos="fade-up">

        {{-- Background Decorative Circles --}}
        <div class="absolute top-20 right-10 w-72 h-72 bg-green-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute bottom-20 left-10 w-72 h-72 bg-yellow-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 w-full">
            <div class="flex flex-col-reverse md:flex-row items-center gap-8 md:gap-12">
                
                {{-- Text Content --}}
                <div class="md:w-1/2 space-y-6 text-center md:text-left" data-aos="fade-right" data-aos-delay="200">
                    <span class="inline-block bg-yellow-100 text-yellow-800 text-sm font-bold px-4 py-2 rounded-full border border-yellow-300">
                        🎓 Penerimaan Siswa Baru 2026 Dibuka!
                    </span>

                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight">
                        Mencetak Generasi <br>
                        <span class="text-green-700 relative inline-block">
                            Cerdas & Islami
                            <svg class="absolute -bottom-2 left-0 w-full h-3 text-yellow-400" viewBox="0 0 200 10" preserveAspectRatio="none">
                                <path d="M0 5 Q 50 0, 100 5 T 200 5" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </h1>

                    <p class="text-base md:text-lg text-gray-700 leading-relaxed">
                        MTs Ibnu Sina berkomitmen menyelenggarakan pendidikan berkualitas yang memadukan ilmu pengetahuan umum dan nilai-nilai keislaman untuk membentuk karakter unggul.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 pt-2 justify-center md:justify-start">
                        <a href="#pendaftaran" 
                           class="group bg-gradient-to-r from-green-700 to-green-800 text-white px-8 py-4 rounded-full font-bold shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                            Daftar Sekarang
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>

                        <a href="#visi-misi" 
                           class="bg-white text-gray-800 border-2 border-green-700 px-8 py-4 rounded-full font-bold hover:bg-green-50 transition-all duration-300 flex items-center justify-center gap-2">
                            Profil Sekolah
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Image/Illustration --}}
                <div class="md:w-1/2 relative" data-aos="fade-left" data-aos-delay="400">
                    <div class="relative w-full max-w-md mx-auto">
                        <div class="aspect-square rounded-full bg-gradient-to-br from-green-100 to-yellow-100 p-8">
                            <img src="{{ asset('img/awal.png') }}" 
                                 alt="Hero Image" 
                                 class="w-full h-full object-contain drop-shadow-2xl">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 
        ============================================
        STATS SECTION - BRANDING HIJAU
        ============================================
        - Background hijau tua
        - Stats card modern dengan hover effect
        - Link ke halaman guru
    --}}
    <section class="bg-gradient-to-r from-green-700 to-green-800 py-12 text-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <a href="{{ route('public.teachers') }}" 
                   class="block bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/20 hover:scale-105 transition-all duration-300 border border-white/20"
                   data-aos="zoom-in" data-aos-delay="100">
                    <h3 class="text-4xl font-bold mb-2">{{ $totalGuru }}</h3>
                    <p class="text-green-100 text-sm underline decoration-yellow-400 underline-offset-4">Lihat Semua Guru &rarr;</p>
                </a>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/20 hover:scale-105 transition-all duration-300 border border-white/20"
                     data-aos="zoom-in" data-aos-delay="200">
                    <h3 class="text-4xl font-bold mb-2">{{ $totalBerita }}</h3>
                    <p class="text-green-100 text-sm">Artikel & Berita</p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/20 hover:scale-105 transition-all duration-300 border border-white/20"
                     data-aos="zoom-in" data-aos-delay="300">
                    <h3 class="text-4xl font-bold mb-2">200+</h3>
                    <p class="text-green-100 text-sm">Siswa Aktif</p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/20 hover:scale-105 transition-all duration-300 border border-white/20"
                     data-aos="zoom-in" data-aos-delay="400">
                    <h3 class="text-4xl font-bold mb-2">A</h3>
                    <p class="text-green-100 text-sm">Akreditasi</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SAMBUTAN KEPALA SEKOLAH - CLEAN & ELEGANT
        ============================================
        - Layout 2 kolom (foto + teks)
        - Foto dengan border dan shadow modern
        - Typography professional
    --}}
    <section class="py-20 bg-white overflow-hidden" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                
                {{-- Foto Kepala Sekolah --}}
                <div class="lg:w-5/12 relative" data-aos="fade-right">
                    <div class="absolute top-5 left-5 w-full h-full bg-green-100 rounded-3xl -z-10 transform rotate-3"></div>
                    
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white group w-full aspect-[3/4]">
                        <img src="{{ asset('img/kepsek.png') }}" 
                             alt="Kepala Sekolah MTs Ibnu Sina" 
                             class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-500">
                        
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-green-900/95 to-transparent p-6 pt-12 text-white">
                            <h3 class="text-xl font-bold leading-tight">Bpk. Dede Muhamad S,S.Pd.I</h3>
                            <p class="text-green-200 text-sm font-medium tracking-wider uppercase">Kepala Madrasah</p>
                        </div>
                    </div>
                </div>

                {{-- Sambutan Text --}}
                <div class="lg:w-7/12" data-aos="fade-left" data-aos-delay="200">
                    <span class="text-green-700 font-bold tracking-wider uppercase text-sm mb-3 block">
                        — Sambutan Kepala Madrasah
                    </span>
                    
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 leading-tight">
                        Mewujudkan Generasi <br>
                        <span class="text-green-700 relative inline-block">
                            Cerdas & Berakhlak Mulia
                            <svg class="absolute -bottom-2 left-0 w-full h-3 text-yellow-400" viewBox="0 0 200 10" preserveAspectRatio="none">
                                <path d="M0 5 Q 50 0, 100 5 T 200 5" stroke="currentColor" stroke-width="3" fill="none"/>
                            </svg>
                        </span>
                    </h2>

                    <div class="prose prose-lg text-gray-700 leading-relaxed space-y-4">
                        <p class="font-semibold text-gray-900">
                            Assalamu'alaikum Warahmatullahi Wabarakatuh.
                        </p>
                        <p>
                            Segala puji bagi Allah SWT yang telah memberikan kita kesempatan untuk terus berkhidmat dalam dunia pendidikan. Selamat datang di website resmi MTs Ibnu Sina.
                        </p>
                        <p>
                            Di era digital yang penuh tantangan ini, kami berkomitmen untuk tidak hanya mencetak siswa yang unggul secara akademis, tetapi juga memiliki fondasi agama yang kuat dan karakter akhlaqul karimah.
                        </p>
                        <p>
                            Mari bersinergi bersama kami untuk menghadirkan pendidikan yang berkualitas dan Rahmatan lil 'Alamin.
                        </p>
                        <p class="font-bold text-gray-900 mt-6">
                            Wassalamu'alaikum Warahmatullahi Wabarakatuh.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION SEJARAH SEKOLAH
        ============================================
    --}}
    <section id="sejarah" class="py-20 bg-gradient-to-br from-green-50 to-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-down">
                <span class="text-green-700 font-bold tracking-wider uppercase text-sm">Profil Sekolah</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                    Sejarah <span class="text-green-700">MTs Ibnu Sina</span>
                </h2>
                <div class="w-24 h-1 bg-yellow-500 mx-auto rounded-full"></div>
            </div>

            <div class="bg-white rounded-3xl shadow-xl p-8 md:p-12" data-aos="zoom-in" data-aos-delay="200">
                <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                    <p class="text-xl font-semibold text-green-700 mb-6">
                        Berdiri sejak tahun 2000, MTs Ibnu Sina telah menjadi salah satu lembaga pendidikan Islam terkemuka di Cikalong Wetan.
                    </p>
                    <p>
                        Berawal dari sebuah impian untuk memberikan pendidikan yang berkualitas dan Islami, kami terus berkembang dan berinovasi untuk memberikan yang terbaik bagi generasi muda Indonesia.
                    </p>
                    <p>
                        Dengan didukung oleh tenaga pengajar profesional dan fasilitas modern, kami berkomitmen mencetak siswa yang tidak hanya cerdas secara intelektual, tetapi juga memiliki karakter islami yang kuat.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION VISI & MISI - CARD MODERN
        ============================================
    --}}
    <section id="visi-misi" class="py-20 bg-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-down">
                <span class="text-green-700 font-bold tracking-wider uppercase text-sm">Tujuan Kami</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                    Visi & Misi <span class="text-green-700">MTs Ibnu Sina</span>
                </h2>
                <div class="w-24 h-1 bg-yellow-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                {{-- Visi Card --}}
                <div class="bg-gradient-to-br from-green-50 to-white rounded-3xl shadow-xl p-8 border-2 border-green-100" data-aos="fade-right" data-aos-delay="200">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-green-700 rounded-2xl flex items-center justify-center text-white text-3xl">
                            🎯
                        </div>
                        <h3 class="text-2xl font-bold text-green-700">Visi</h3>
                    </div>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Menjadi lembaga pendidikan Islam yang unggul dalam menghasilkan generasi yang cerdas, beriman, bertakwa, dan berakhlak mulia.
                    </p>
                </div>

                {{-- Misi Card --}}
                <div class="bg-gradient-to-br from-yellow-50 to-white rounded-3xl shadow-xl p-8 border-2 border-yellow-100" data-aos="fade-left" data-aos-delay="400">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-yellow-600 rounded-2xl flex items-center justify-center text-white text-3xl">
                            🚀
                        </div>
                        <h3 class="text-2xl font-bold text-yellow-700">Misi</h3>
                    </div>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start gap-3">
                            <span class="text-yellow-600 font-bold text-xl">✓</span>
                            <span>Menyelenggarakan pendidikan berkualitas berbasis nilai-nilai Islam</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-yellow-600 font-bold text-xl">✓</span>
                            <span>Membentuk karakter siswa yang berakhlakul karimah</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-yellow-600 font-bold text-xl">✓</span>
                            <span>Mengembangkan potensi akademik dan non-akademik siswa</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-yellow-600 font-bold text-xl">✓</span>
                            <span>Mempersiapkan siswa menghadapi tantangan masa depan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION STRUKTUR ORGANISASI
        ============================================
    --}}
    <section id="struktur" class="py-20 bg-gradient-to-br from-green-50 to-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-down">
                <span class="text-green-700 font-bold tracking-wider uppercase text-sm">Organisasi</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                    Struktur <span class="text-green-700">Organisasi</span>
                </h2>
                <div class="w-24 h-1 bg-yellow-500 mx-auto rounded-full"></div>
            </div>

            <div class="bg-white rounded-3xl shadow-xl p-8 md:p-12" data-aos="zoom-in" data-aos-delay="200">
                <div class="space-y-6">
                    {{-- Kepala Sekolah --}}
                    <div class="bg-green-700 text-white rounded-2xl p-6 text-center">
                        <div class="text-4xl mb-2">👨‍💼</div>
                        <h4 class="font-bold text-xl">Kepala Madrasah</h4>
                        <p class="text-green-100">Nama Kepala Sekolah, M.Pd.I</p>
                    </div>

                    {{-- Level 2 --}}
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="bg-yellow-100 rounded-2xl p-6 text-center border-2 border-yellow-300">
                            <div class="text-3xl mb-2">👨‍🏫</div>
                            <h5 class="font-bold text-gray-900">Wakil Kepala Kurikulum</h5>
                            <p class="text-gray-600 text-sm">Nama Wakil, S.Pd</p>
                        </div>
                        <div class="bg-yellow-100 rounded-2xl p-6 text-center border-2 border-yellow-300">
                            <div class="text-3xl mb-2">👨‍🎓</div>
                            <h5 class="font-bold text-gray-900">Wakil Kepala Kesiswaan</h5>
                            <p class="text-gray-600 text-sm">Nama Wakil, S.Pd</p>
                        </div>
                        <div class="bg-yellow-100 rounded-2xl p-6 text-center border-2 border-yellow-300">
                            <div class="text-3xl mb-2">📊</div>
                            <h5 class="font-bold text-gray-900">Wakil Kepala Humas</h5>
                            <p class="text-gray-600 text-sm">Nama Wakil, S.Pd</p>
                        </div>
                    </div>

                    <p class="text-center text-gray-500 text-sm italic">
                        * Struktur organisasi lengkap dapat diunduh di kantor Tata Usaha
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION PROGRAM UNGGULAN
        ============================================
    --}}
    <section id="program" class="py-20 bg-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-down">
                <span class="text-green-700 font-bold tracking-wider uppercase text-sm">Program Unggulan</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                    Program <span class="text-green-700">Madrasah</span>
                </h2>
                <div class="w-24 h-1 bg-yellow-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                {{-- Program 1 --}}
                <div class="bg-gradient-to-br from-green-50 to-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 border border-green-100" data-aos="zoom-in" data-aos-delay="100">
                    <div class="w-16 h-16 bg-green-700 rounded-2xl flex items-center justify-center text-white text-3xl mb-6">
                        📖
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Tahfidz Al-Qur'an</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Program menghafal Al-Qur'an dengan target minimal 2 Juz selama masa pendidikan.
                    </p>
                </div>

                {{-- Program 2 --}}
                <div class="bg-gradient-to-br from-yellow-50 to-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 border border-yellow-100" data-aos="zoom-in" data-aos-delay="200">
                    <div class="w-16 h-16 bg-yellow-600 rounded-2xl flex items-center justify-center text-white text-3xl mb-6">
                        🌍
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Bilingual Class</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Pembelajaran dengan dua bahasa pengantar: Bahasa Indonesia dan Bahasa Inggris.
                    </p>
                </div>

                {{-- Program 3 --}}
                <div class="bg-gradient-to-br from-green-50 to-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 border border-green-100" data-aos="zoom-in" data-aos-delay="300">
                    <div class="w-16 h-16 bg-green-700 rounded-2xl flex items-center justify-center text-white text-3xl mb-6">
                        💻
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Digital Learning</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Pembelajaran berbasis teknologi dengan fasilitas lab komputer dan smart classroom.
                    </p>
                </div>

                {{-- Program 4 --}}
                <div class="bg-gradient-to-br from-yellow-50 to-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 border border-yellow-100" data-aos="zoom-in" data-aos-delay="400">
                    <div class="w-16 h-16 bg-yellow-600 rounded-2xl flex items-center justify-center text-white text-3xl mb-6">
                        🎯
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Character Building</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Pembentukan karakter islami melalui pembiasaan akhlak mulia setiap hari.
                    </p>
                </div>

                {{-- Program 5 --}}
                <div class="bg-gradient-to-br from-green-50 to-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 border border-green-100" data-aos="zoom-in" data-aos-delay="500">
                    <div class="w-16 h-16 bg-green-700 rounded-2xl flex items-center justify-center text-white text-3xl mb-6">
                        🏆
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Prestasi Olimpiade</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Pembinaan intensif untuk kompetisi sains dan olimpiade tingkat nasional.
                    </p>
                </div>

                {{-- Program 6 --}}
                <div class="bg-gradient-to-br from-yellow-50 to-white rounded-3xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 border border-yellow-100" data-aos="zoom-in" data-aos-delay="600">
                    <div class="w-16 h-16 bg-yellow-600 rounded-2xl flex items-center justify-center text-white text-3xl mb-6">
                        ⚽
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Ekstrakurikuler</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Beragam pilihan ekskul: Pramuka, Olahraga, Seni, Robotik, dan lainnya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION GURU - SCROLLING VERTICAL
        ============================================
    --}}
    <section id="guru" class="py-20 bg-gradient-to-br from-green-50 to-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center gap-12">
                
                {{-- Text Content --}}
                <div class="md:w-1/2" data-aos="fade-right">
                    <span class="text-green-700 font-bold tracking-wider uppercase text-sm">Tim Pengajar Kami</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                        Bertemu dengan Para <br> 
                        <span class="text-green-700 relative inline-block">
                            Pendidik Profesional
                            <svg class="absolute -bottom-2 left-0 w-full h-3 text-yellow-400" viewBox="0 0 200 10" preserveAspectRatio="none">
                                <path d="M0 5 Q 50 0, 100 5 T 200 5" stroke="currentColor" stroke-width="3" fill="none"/>
                            </svg>
                        </span>
                    </h2>
                    <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                        Kami memiliki tim pengajar yang berdedikasi tinggi, berpengalaman, dan siap membimbing siswa mencapai potensi terbaiknya.
                    </p>
                    <a href="{{ route('public.teachers') }}" 
                       class="inline-flex items-center gap-2 bg-green-700 text-white px-6 py-3 rounded-full font-bold hover:bg-green-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                        Lihat Semua Guru & Staf
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                </div>

                {{-- Scrolling Teachers --}}
                <div class="md:w-1/2 relative" data-aos="fade-left" data-aos-delay="200">
                    <div class="absolute top-0 left-0 w-full h-20 bg-gradient-to-b from-green-50 to-transparent z-10 pointer-events-none"></div>
                    <div class="absolute bottom-0 left-0 w-full h-20 bg-gradient-to-t from-green-50 to-transparent z-10 pointer-events-none"></div>

                    <div class="h-[500px] overflow-hidden bg-white rounded-3xl shadow-xl border-2 border-green-100 p-4 relative">
                        <div class="animate-vertical-scroll space-y-4">
                            @foreach($teachers as $teacher)
                                <a href="{{ route('teachers.show.public', $teacher->id) }}" 
                                   class="block bg-gradient-to-r from-green-50 to-white p-4 rounded-2xl shadow-sm border border-green-100 flex items-center gap-4 hover:shadow-lg hover:scale-105 transition-all duration-300 group">
                                    <div class="w-16 h-16 flex-shrink-0 rounded-full overflow-hidden bg-gray-200 border-2 border-green-700 shadow-md">
                                        @if($teacher->photo)
                                            <img src="{{ asset('storage/' . $teacher->photo) }}" 
                                                 class="w-full h-full object-cover" 
                                                 alt="{{ $teacher->name }}">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-green-100">
                                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 group-hover:text-green-700 transition">{{ $teacher->name }}</h4>
                                        <p class="text-xs text-green-600 font-semibold uppercase">{{ $teacher->position }}</p>
                                    </div>
                                </a>
                            @endforeach

                            {{-- Duplicate for infinite scroll --}}
                            @foreach($teachers as $teacher)
                                <a href="{{ route('teachers.show.public', $teacher->id) }}" 
                                   class="block bg-gradient-to-r from-green-50 to-white p-4 rounded-2xl shadow-sm border border-green-100 flex items-center gap-4 hover:shadow-lg hover:scale-105 transition-all duration-300 group">
                                    <div class="w-16 h-16 flex-shrink-0 rounded-full overflow-hidden bg-gray-200 border-2 border-green-700 shadow-md">
                                        @if($teacher->photo)
                                            <img src="{{ asset('storage/' . $teacher->photo) }}" 
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-green-100">
                                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 group-hover:text-green-700 transition">{{ $teacher->name }}</h4>
                                        <p class="text-xs text-green-600 font-semibold uppercase">{{ $teacher->position }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION FASILITAS - GRID MODERN
        ============================================
    --}}
    <section id="fasilitas" class="py-20 bg-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-down">
                <span class="text-green-700 font-bold tracking-wider uppercase text-sm">Fasilitas Lengkap</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                    Fasilitas <span class="text-green-700">Madrasah</span>
                </h2>
                <div class="w-24 h-1 bg-yellow-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Fasilitas Items --}}
                @php
                $facilities = [
                    ['icon' => '🏫', 'title' => 'Ruang Kelas AC', 'desc' => '15 ruang kelas ber-AC dengan kapasitas maksimal 30 siswa'],
                    ['icon' => '📚', 'title' => 'Perpustakaan Digital', 'desc' => 'Koleksi 5000+ buku dan akses e-library'],
                    ['icon' => '💻', 'title' => 'Lab Komputer', 'desc' => '40 unit komputer dengan internet cepat'],
                    ['icon' => '🔬', 'title' => 'Lab IPA', 'desc' => 'Laboratorium lengkap untuk praktikum sains'],
                    ['icon' => '🕌', 'title' => 'Masjid', 'desc' => 'Masjid representatif untuk ibadah berjamaah'],
                    ['icon' => '⚽', 'title' => 'Lapangan Olahraga', 'desc' => 'Lapangan basket, voli, dan futsal'],
                    ['icon' => '🍽️', 'title' => 'Kantin Sehat', 'desc' => 'Kantin dengan menu sehat dan higienis'],
                    ['icon' => '🚌', 'title' => 'Bus Sekolah', 'desc' => 'Layanan antar-jemput untuk siswa'],
                ];
                @endphp

                @foreach($facilities as $index => $facility)
                <div class="bg-gradient-to-br from-green-50 to-white rounded-2xl shadow-lg p-6 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-green-100" 
                     data-aos="zoom-in" 
                     data-aos-delay="{{ $index * 100 }}">
                    <div class="text-5xl mb-4">{{ $facility['icon'] }}</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $facility['title'] }}</h3>
                    <p class="text-gray-600 text-sm">{{ $facility['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION GALERI - GRID PHOTOS
        ============================================
    --}}
    <section id="galeri" class="py-20 bg-gradient-to-br from-green-50 to-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-end mb-12">
                <div data-aos="fade-right">
                    <span class="text-green-700 font-bold tracking-wider uppercase text-sm">Dokumentasi</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2">
                        Galeri <span class="text-green-700">Kegiatan</span>
                    </h2>
                </div>
                <a href="{{ route('public.gallery') }}" 
                   class="hidden md:inline-flex items-center gap-2 text-green-700 font-bold hover:text-green-800 hover:gap-3 transition-all"
                   data-aos="fade-left">
                    Lihat Semua Foto
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @forelse($galleries as $index => $gallery)
                    <div class="relative group overflow-hidden rounded-2xl shadow-lg h-64 cursor-pointer border-2 border-green-100" 
                         data-aos="zoom-in" 
                         data-aos-delay="{{ $index * 100 }}">
                        <img src="{{ asset('storage/' . $gallery->image) }}" 
                             class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500" 
                             alt="{{ $gallery->title }}">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-green-900/90 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-4">
                            <p class="text-white font-bold text-sm">{{ $gallery->title ?? 'Kegiatan Sekolah' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-10 text-gray-400">
                        Belum ada foto galeri.
                    </div>
                @endforelse
            </div>

            <div class="mt-8 text-center md:hidden">
                <a href="{{ route('public.gallery') }}" 
                   class="inline-flex items-center gap-2 text-green-700 font-bold hover:text-green-800">
                    Lihat Semua Foto
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION BERITA - CARD MODERN
        ============================================
    --}}
    <section id="berita" class="py-20 bg-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-down">
                <span class="text-green-700 font-bold tracking-wider uppercase text-sm">Informasi Terkini</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                    Kabar Sekolah <span class="text-green-700">Terbaru</span>
                </h2>
                <div class="w-24 h-1 bg-yellow-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($posts as $index => $post)
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100" 
                     data-aos="fade-up" 
                     data-aos-delay="{{ $index * 100 }}">
                    <div class="relative h-48 bg-gray-200">
                        @if($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" 
                                 class="w-full h-full object-cover" 
                                 alt="{{ $post->title }}">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4 bg-green-700 text-white text-xs font-bold px-3 py-1 rounded-full uppercase">
                            {{ $post->category }}
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="text-sm text-gray-500 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $post->created_at->format('d M Y') }}
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-3 hover:text-green-700 transition">
                            <a href="{{ route('posts.show', $post->slug) }}">
                                {{ \Illuminate\Support\Str::limit($post->title, 50) }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 100) }}
                        </p>
                        
                        <a href="{{ route('posts.show', $post->slug) }}" 
                           class="inline-flex items-center gap-2 text-green-700 font-semibold hover:text-green-800 hover:gap-3 transition-all">
                            Baca Selengkapnya
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-10">
                    <p class="text-gray-500">Belum ada berita yang diterbitkan.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION SYARAT PENDAFTARAN - CHECKLIST MODERN
        ============================================
    --}}
    <section id="syarat" class="py-20 bg-gradient-to-br from-green-50 to-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-down">
                <span class="text-green-700 font-bold tracking-wider uppercase text-sm">Persyaratan</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                    Syarat <span class="text-green-700">Pendaftaran</span>
                </h2>
                <div class="w-24 h-1 bg-yellow-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                @php
                $requirements = [
                    'Fotokopi Ijazah SD/MI (dilegalisir)',
                    'Fotokopi SKHUN SD/MI (dilegalisir)',
                    'Fotokopi Akta Kelahiran',
                    'Fotokopi Kartu Keluarga',
                    'Pas foto berwarna 3x4 (5 lembar)',
                    'Fotokopi KTP Orang Tua',
                    'Surat Keterangan Sehat dari Dokter',
                    'Surat Keterangan Kelakuan Baik dari Sekolah',
                ];
                @endphp

                @foreach($requirements as $index => $req)
                <div class="flex items-start gap-4 bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-green-100" 
                     data-aos="fade-right" 
                     data-aos-delay="{{ $index * 100 }}">
                    <div class="flex-shrink-0 w-8 h-8 bg-green-700 text-white rounded-full flex items-center justify-center font-bold">
                        ✓
                    </div>
                    <p class="text-gray-700 font-medium">{{ $req }}</p>
                </div>
                @endforeach
            </div>

            <div class="mt-12 text-center" data-aos="zoom-in" data-aos-delay="800">
                <div class="bg-yellow-100 border-2 border-yellow-300 rounded-2xl p-6 inline-block">
                    <p class="text-gray-700 font-semibold">
                        💡 <span class="text-yellow-800">Info:</span> Semua dokumen dibawa saat daftar ulang setelah dinyatakan lulus seleksi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION PENDAFTARAN ONLINE - CTA BESAR
        ============================================
    --}}
    <section id="pendaftaran" class="py-20 bg-gradient-to-r from-green-700 to-green-800 text-white" data-aos="fade-up">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <div class="mb-8" data-aos="zoom-in">
                <h2 class="text-4xl md:text-5xl font-extrabold mb-4">
                    Daftar Sekarang!
                </h2>
                <p class="text-green-100 text-lg md:text-xl">
                    Bergabunglah dengan keluarga besar MTs Ibnu Sina dan raih masa depan gemilang bersama kami.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6 mb-12">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-4xl mb-3">📝</div>
                    <h3 class="font-bold text-xl mb-2">1. Isi Formulir</h3>
                    <p class="text-green-100 text-sm">Lengkapi data diri dan upload dokumen persyaratan</p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-4xl mb-3">📋</div>
                    <h3 class="font-bold text-xl mb-2">2. Tes Seleksi</h3>
                    <p class="text-green-100 text-sm">Ikuti tes tertulis dan wawancara</p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-4xl mb-3">🎉</div>
                    <h3 class="font-bold text-xl mb-2">3. Daftar Ulang</h3>
                    <p class="text-green-100 text-sm">Bawa dokumen asli dan serahkan di sekolah</p>
                </div>
            </div>

            <div data-aos="zoom-in" data-aos-delay="400">
                <a href="#ppdb" 
                   class="inline-flex items-center gap-3 bg-yellow-500 text-gray-900 px-10 py-5 rounded-full font-bold text-lg hover:bg-yellow-400 transition-all duration-300 shadow-2xl hover:shadow-3xl hover:-translate-y-1">
                    Mulai Pendaftaran Online
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION PPDB - LOGIN & REGISTER (dari original)
        ============================================
        - Form login dan register dengan tab
        - Moved dari posisi lama, styling disesuaikan dengan branding
    --}}
    <section id="ppdb" class="py-20 bg-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                
                {{-- Text Content --}}
                <div class="lg:w-1/2 text-center lg:text-left" data-aos="fade-right">
                    <span class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wider mb-4 inline-block border border-yellow-300">
                        Penerimaan Peserta Didik Baru {{ date('Y') }}/{{ date('Y')+1 }}
                    </span>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">
                        Portal <span class="text-green-700">Calon Siswa</span>
                    </h2>
                    <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                        Segera daftarkan diri Anda di MTs Ibnu Sina. Kuota terbatas! 
                        Silakan buat akun untuk memulai proses pendaftaran atau masuk jika sudah mendaftar.
                    </p>
                </div>

                {{-- Login/Register Form --}}
                <div class="lg:w-1/2 w-full" x-data="{ tab: '{{ $errors->any() ? 'register' : 'login' }}' }" data-aos="fade-left" data-aos-delay="200"> 
                    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-green-100">
                        
                        {{-- Tab Buttons --}}
                        <div class="flex text-center font-bold text-lg border-b-2 bg-gray-50">
                            <button @click="tab = 'login'" 
                                :class="{ 'text-green-700 border-b-4 border-green-700 bg-white': tab === 'login', 'text-gray-500 hover:text-gray-700': tab !== 'login' }"
                                class="w-1/2 py-5 transition duration-300">
                                MASUK SISWA
                            </button>
                            <button @click="tab = 'register'" 
                                :class="{ 'text-green-700 border-b-4 border-green-700 bg-white': tab === 'register', 'text-gray-500 hover:text-gray-700': tab !== 'register' }"
                                class="w-1/2 py-5 transition duration-300">
                                DAFTAR BARU
                            </button>
                        </div>

                        <div class="p-8">
                            
                            {{-- Login Form --}}
                            <div x-show="tab === 'login'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    
                                    <div class="mb-4">
                                        <label class="block text-gray-700 font-bold mb-2 text-sm">Email / NISN</label>
                                        <input type="email" name="email" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-green-700 focus:ring focus:ring-green-200 py-3" placeholder="Masukkan email terdaftar" required>
                                        @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="mb-6">
                                        <label class="block text-gray-700 font-bold mb-2 text-sm">Password</label>
                                        <input type="password" name="password" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-green-700 focus:ring focus:ring-green-200 py-3" placeholder="********" required>
                                    </div>

                                    <button type="submit" class="w-full bg-gradient-to-r from-green-700 to-green-800 text-white font-bold py-4 rounded-xl hover:from-green-800 hover:to-green-900 transition-all shadow-lg transform hover:-translate-y-0.5">
                                        MASUK SEKARANG
                                    </button>

                                    <p class="text-center text-gray-500 text-sm mt-4">
                                        Belum punya akun? <a href="#" @click.prevent="tab = 'register'" class="text-green-700 font-bold hover:underline">Daftar dulu</a>
                                    </p>
                                </form>
                            </div>

                            {{-- Register Form --}}
                            <div x-show="tab === 'register'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">
                                <form method="POST" action="{{ route('register') }}">
                                    @csrf

                                    <input type="hidden" name="role" value="siswa">

                                    <div class="mb-3">
                                        <label class="block text-gray-700 font-bold mb-1 text-sm">Nama Lengkap Siswa</label>
                                        <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded-xl shadow-sm py-2.5" placeholder="Nama sesuai ijazah" required>
                                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="block text-gray-700 font-bold mb-1 text-sm">NISN (Nomor Induk Siswa Nasional)</label>
                                        <input type="number" name="nisn" value="{{ old('nisn') }}" class="w-full border-gray-300 rounded-xl shadow-sm py-2.5" placeholder="Contoh: 0012345678" required>
                                        @error('nisn') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="block text-gray-700 font-bold mb-1 text-sm">Email Aktif</label>
                                        <input type="email" name="email" value="{{ old('email') }}" class="w-full border-gray-300 rounded-xl shadow-sm py-2.5" placeholder="email@contoh.com" required>
                                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 mb-4">
                                        <div>
                                            <label class="block text-gray-700 font-bold mb-1 text-sm">Password</label>
                                            <input type="password" name="password" class="w-full border-gray-300 rounded-xl shadow-sm py-2.5" required>
                                        </div>
                                        <div>
                                            <label class="block text-gray-700 font-bold mb-1 text-sm">Ulangi Password</label>
                                            <input type="password" name="password_confirmation" class="w-full border-gray-300 rounded-xl shadow-sm py-2.5" required>
                                        </div>
                                    </div>
                                    @error('password') <span class="text-red-500 text-xs block mb-2">{{ $message }}</span> @enderror

                                    <button type="submit" class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 text-gray-900 font-bold py-4 rounded-xl hover:from-yellow-600 hover:to-yellow-700 transition-all shadow-lg transform hover:-translate-y-0.5">
                                        DAFTAR SEKARANG
                                    </button>
                                    
                                    <p class="text-center text-gray-500 text-sm mt-4">
                                        Sudah punya akun? <a href="#" @click.prevent="tab = 'login'" class="text-green-700 font-bold hover:underline">Masuk disini</a>
                                    </p>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 
        ============================================
        SECTION MAPS - GOOGLE MAPS EMBED
        ============================================
    --}}
    <section id="maps" class="py-20 bg-gradient-to-br from-green-50 to-white" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-down">
                <span class="text-green-700 font-bold tracking-wider uppercase text-sm">Lokasi Kami</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-4">
                    Peta <span class="text-green-700">Madrasah</span>
                </h2>
                <div class="w-24 h-1 bg-yellow-500 mx-auto rounded-full"></div>
            </div>

            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-green-100" data-aos="zoom-in" data-aos-delay="200">
                {{-- Ganti URL iframe dengan lokasi sebenarnya --}}
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3954.0272932658545!2d108.18071007527823!3d-7.680214376032349!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e65e72d21e639e5%3A0x639010df69ceda71!2sMI%20Cisasah!5e0!3m2!1sid!2sid!4v1771071953653!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    class="w-full">
                </iframe>
            </div>

            <div class="mt-8 text-center" data-aos="fade-up" data-aos-delay="400">
                <p class="text-gray-600 text-lg mb-4">
                    📍 MI Cisasah Kp.cisasah, Ds.Cibeber, Kec. Cikalong, Kab.Tasikmalaya, Jawa Barat 46195
                </p>
                <a href="https://maps.google.com" 
                   target="_blank"
                   class="inline-flex items-center gap-2 bg-green-700 text-white px-6 py-3 rounded-full font-bold hover:bg-green-800 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                    Buka di Google Maps
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- 
        ============================================
        FOOTER - BRANDING HIJAU GELAP
        ============================================
    --}}
    <footer id="kontak" class="bg-gradient-to-r from-gray-900 to-gray-800 text-white py-16" data-aos="fade-up">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-12 mb-8">
                
                {{-- About --}}
                <div data-aos="fade-right">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('img/mts.png') }}" alt="Logo" class="w-12 h-12">
                        <div>
                            <h4 class="text-xl font-bold">MTs Ibnu Sina</h4>
                            <p class="text-gray-400 text-sm">Cikalong Wetan</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Mewujudkan pendidikan yang islami, modern, dan kompetitif untuk melahirkan generasi pemimpin masa depan yang berakhlak mulia.
                    </p>
                </div>
                
                {{-- Contact --}}
                <div data-aos="fade-up" data-aos-delay="200">
                    <h4 class="text-xl font-bold mb-4 text-green-400">Hubungi Kami</h4>
                    <ul class="space-y-3 text-gray-400 text-sm">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Jl. Pendidikan No. 123, Cikalong Wetan, Bandung Barat</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span>(022) 123-4567</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span>info@mtsibnusina.sch.id</span>
                        </li>
                    </ul>
                </div>

                {{-- Social Media --}}
                <div data-aos="fade-left" data-aos-delay="400">
                    <h4 class="text-xl font-bold mb-4 text-green-400">Ikuti Kami</h4>
                    <div class="flex gap-3">
                        <a href="#" class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center hover:bg-green-700 transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                        </a>
                        <a href="#" class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center hover:bg-green-700 transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center hover:bg-green-700 transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        </a>
                    </div>
                    
                    <div class="mt-6">
                        <h5 class="font-bold text-sm text-gray-400 mb-3">Newsletter</h5>
                        <form class="flex gap-2">
                            <input type="email" placeholder="Email Anda" class="flex-1 px-4 py-2 rounded-lg bg-gray-800 border border-gray-700 text-sm focus:outline-none focus:border-green-500">
                            <button class="bg-green-700 px-4 py-2 rounded-lg hover:bg-green-800 transition text-sm font-bold">
                                Subscribe
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 pt-8 text-center">
                <p class="text-gray-400 text-sm">
                    &copy; {{ date('Y') }} MTs Ibnu Sina Cikalong Wetan. All rights reserved.
                </p>
                <p class="text-gray-500 text-xs mt-2">
                    Designed with ❤️ by IT Team MTs Ibnu Sina
                </p>
            </div>
        </div>
    </footer>

    {{-- 
        ============================================
        JAVASCRIPT SECTION
        ============================================
        - Navbar scroll effect (background berubah)
        - Mobile menu toggle
        - Dropdown mobile
        - Smooth scroll
        - AOS animation initialization
    --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // ==========================================
        // NAVBAR SCROLL EFFECT - Background berubah saat scroll
        // ==========================================
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('bg-white/95', 'backdrop-blur-lg', 'shadow-lg');
                navbar.classList.remove('bg-transparent');
            } else {
                navbar.classList.remove('bg-white/95', 'backdrop-blur-lg', 'shadow-lg');
                navbar.classList.add('bg-transparent');
            }
        });

        // ==========================================
        // MOBILE MENU TOGGLE
        // ==========================================
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });

        // ==========================================
        // MOBILE DROPDOWN TOGGLES
        // ==========================================
        const mobileDropdowns = document.querySelectorAll('.mobile-dropdown');
        
        mobileDropdowns.forEach(dropdown => {
            const btn = dropdown.querySelector('.mobile-dropdown-btn');
            const content = dropdown.querySelector('.mobile-dropdown-content');
            const icon = btn.querySelector('svg');
            
            btn.addEventListener('click', function() {
                content.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');
            });
        });

        // ==========================================
        // CLOSE MOBILE MENU - Click outside
        // ==========================================
        document.addEventListener('click', function(event) {
            if (!event.target.closest('nav')) {
                mobileMenu.classList.add('hidden');
            }
        });

        // ==========================================
        // CLOSE MOBILE MENU - Click link
        // ==========================================
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.add('hidden');
            });
        });

        // ==========================================
        // SMOOTH SCROLL untuk anchor links
        // ==========================================
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 80; // offset untuk navbar
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

    });
    </script>

    {{-- AOS Animation Library --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS Animation
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100,
        });
    </script>

    {{-- 
        ============================================
        CUSTOM CSS - ANIMATIONS & STYLES
        ============================================
    --}}
    <style>
        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        /* Animasi Blob untuk hero section */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }

        /* Animasi Vertical Scroll untuk section guru */
        @keyframes scrollVertical {
            0% { transform: translateY(0); }
            100% { transform: translateY(-50%); }
        }
        .animate-vertical-scroll {
            animation: scrollVertical 30s linear infinite;
        }
        .animate-vertical-scroll:hover {
            animation-play-state: paused;
        }

        /* Dropdown smooth animation */
        .group:hover .group-hover\:opacity-100 {
            animation: fadeInDown 0.2s ease-out;
        }
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Mobile menu slide animation */
        #mobile-menu {
            animation: slideDown 0.3s ease-out;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Prevent body scroll when mobile menu open */
        @media (max-width: 1023px) {
            body:has(#mobile-menu:not(.hidden)) {
                overflow: hidden;
            }
        }

        /* Custom underline animation untuk nav links */
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #E0A800; /* Yellow accent */
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
    </style>

</body>
</html>