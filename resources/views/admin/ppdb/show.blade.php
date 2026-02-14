<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Verifikasi Data Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex gap-4 mb-4">
                <a href="{{ route('admin.ppdb.index') }}" class="text-gray-500 hover:text-gray-700">&larr; Kembali ke Daftar</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex justify-between items-start border-b pb-4 mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $ppdb->nama_lengkap }}</h1>
                        <p class="text-gray-500">NISN: {{ $ppdb->nisn }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Status Saat Ini</p>
                        <span class="text-xl font-bold uppercase tracking-wider 
                            {{ $ppdb->status == 'approved' ? 'text-green-600' : ($ppdb->status == 'rejected' ? 'text-red-600' : 'text-yellow-600') }}">
                            {{ $ppdb->status }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-x-8 gap-y-4 text-sm">
                    <div>
                        <p class="text-gray-500">Tempat, Tanggal Lahir</p>
                        <p class="font-medium">{{ $ppdb->tempat_lahir }}, {{ $ppdb->tanggal_lahir }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Jenis Kelamin</p>
                        <p class="font-medium">{{ $ppdb->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Asal Sekolah</p>
                        <p class="font-medium">{{ $ppdb->asal_sekolah }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Alamat</p>
                        <p class="font-medium">{{ $ppdb->alamat }}</p>
                    </div>
                </div>
            </div>

           <div class="mt-8">
                        <h4 class="font-bold text-gray-700 mb-4 text-lg border-b pb-2">📂 Kelengkapan Berkas</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @php
                                $files = [
                                    'kk' => 'Kartu Keluarga',
                                    'pas_foto' => 'Pas Foto',
                                    'akte' => 'Akte Kelahiran',
                                    'skhun' => 'SKHUN (Legalisir)',  // BARU
                                    'ktp_ortu' => 'KTP Orang Tua',   // BARU
                                    'skkb' => 'Surat Kelakuan Baik', // BARU
                                    'kip' => 'KIP / PKH (Opsional)'
                                ];
                            @endphp

                            @foreach($files as $key => $label)
                                <div class="border rounded-lg p-4 flex items-center justify-between bg-gray-50">
                                    <div>
                                        <p class="text-sm font-bold text-gray-700">{{ $label }}</p>
                                        @if($ppdb->file && $ppdb->file->$key)
                                            <span class="text-xs text-green-600 font-semibold">Ada File</span>
                                        @else
                                            <span class="text-xs text-red-500 font-semibold">Tidak Ada</span>
                                        @endif
                                    </div>

                                    @if($ppdb->file && $ppdb->file->$key)
                                        <a href="{{ asset('storage/' . $ppdb->file->$key) }}" target="_blank" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700 transition">
                                            Lihat
                                        </a>
                                    @else
                                        <button disabled class="bg-gray-300 text-gray-500 px-3 py-1 rounded text-xs cursor-not-allowed">
                                            -
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-indigo-500">
                <h3 class="font-bold text-lg mb-4">Keputusan Panitia</h3>
                
                <form action="{{ route('admin.ppdb.verifikasi', $ppdb->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-2">Pesan untuk Siswa (Wajib diisi)</label>
                        <textarea name="message" rows="3" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: Selamat, berkas Anda lengkap dan Anda dinyatakan Lulus. Silakan daftar ulang pada tanggal..." required>{{ $ppdb->message }}</textarea>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" name="status" value="approved" class="flex-1 bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 shadow transition">
                            ✅ TERIMA SISWA (LULUS)
                        </button>
                        
                        <button type="submit" name="status" value="rejected" class="flex-1 bg-red-600 text-white py-3 rounded-lg font-bold hover:bg-red-700 shadow transition">
                            ❌ TOLAK PENDAFTARAN
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>