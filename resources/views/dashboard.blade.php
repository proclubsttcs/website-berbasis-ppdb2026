<x-app-layout>
    
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Ringkasan Statistik</h2>
        <p class="text-gray-600">Pantau perkembangan data sekolah secara real-time.</p>
    </div>

    @if(Auth::user()->role == 'admin')
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-semibold mb-1">Total Guru</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalGuru }}</p>
            </div>
            <div class="p-3 bg-blue-50 rounded-full text-blue-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-semibold mb-1">Pendaftar PPDB</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalSiswa }}</p>
            </div>
            <div class="p-3 bg-green-50 rounded-full text-green-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-semibold mb-1">Berita & Artikel</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalBerita }}</p>
            </div>
            <div class="p-3 bg-purple-50 rounded-full text-purple-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-semibold mb-1">Foto Galeri</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalGaleri }}</p>
            </div>
            <div class="p-3 bg-yellow-50 rounded-full text-yellow-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Status Penerimaan Siswa</h3>
            <div class="h-64">
                <canvas id="chartStatus"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Statistik Data Sekolah</h3>
            <div class="h-64">
                <canvas id="chartData"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 1. DATA UNTUK GRAFIK PIE (STATUS PPDB)
        const ctxStatus = document.getElementById('chartStatus').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: ['Diterima', 'Menunggu', 'Ditolak'],
                datasets: [{
                    data: [
                        {{ $grafikStatus['approved'] ?? 0 }}, 
                        {{ $grafikStatus['pending'] ?? 0 }}, 
                        {{ $grafikStatus['rejected'] ?? 0 }}
                    ],
                    backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
                    hoverOffset: 4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        // 2. DATA UNTUK GRAFIK BAR (STATISTIK UMUM)
        const ctxData = document.getElementById('chartData').getContext('2d');
        new Chart(ctxData, {
            type: 'bar',
            data: {
                labels: ['Guru', 'Siswa Baru', 'Berita', 'Galeri'],
                datasets: [{
                    label: 'Jumlah Data',
                    data: [{{ $totalGuru }}, {{ $totalSiswa }}, {{ $totalBerita }}, {{ $totalGaleri }}],
                    backgroundColor: ['#3B82F6', '#10B981', '#8B5CF6', '#F59E0B'],
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } }
            }
        });
    </script>
    
    @else
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-bold text-gray-900">Selamat Datang!</h3>
            <p class="mt-2 text-gray-600">Silakan akses menu <strong>PPDB Saya</strong> di samping kiri untuk mengelola pendaftaran Anda.</p>
        </div>
    @endif

</x-app-layout>