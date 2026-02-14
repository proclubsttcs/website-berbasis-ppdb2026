<x-app-layout>
    
    <div class="mb-6 sm:mb-8">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-800">Halo, {{ explode(' ', Auth::user()->name)[0] }}! 👋</h2>
        <p class="text-sm sm:text-base text-gray-500 mt-1">Selamat datang di Portal PPDB Online.</p>
    </div>

    <div class="w-full py-4 mb-6 overflow-x-auto">
        <div class="min-w-[600px] flex items-center px-2"> <div class="flex items-center text-blue-600 relative flex-1">
                <div class="rounded-full h-10 w-10 sm:h-12 sm:w-12 py-3 border-2 border-blue-600 bg-blue-600 text-white flex items-center justify-center font-bold shadow-md z-10 text-sm sm:text-base">
                    ✓
                </div>
                <div class="absolute top-0 -ml-10 text-center mt-12 sm:mt-14 w-32 text-[10px] sm:text-xs font-bold uppercase text-blue-600">Akun Aktif</div>
                <div class="flex-auto border-t-4 border-blue-600 mx-2"></div>
            </div>

            <div class="flex items-center text-{{ $ppdb->nama_lengkap ? 'blue-600' : 'gray-400' }} relative flex-1">
                <div class="rounded-full h-10 w-10 sm:h-12 sm:w-12 py-3 border-2 {{ $ppdb->nama_lengkap ? 'border-blue-600 bg-blue-600 text-white' : 'border-gray-300 bg-white text-gray-500' }} flex items-center justify-center font-bold shadow-md z-10 text-sm sm:text-base">
                    2
                </div>
                <div class="absolute top-0 -ml-10 text-center mt-12 sm:mt-14 w-32 text-[10px] sm:text-xs font-bold uppercase">Biodata</div>
                <div class="flex-auto border-t-4 {{ $ppdb->nama_lengkap ? 'border-blue-600' : 'border-gray-300' }} mx-2"></div>
            </div>

            <div class="flex items-center text-{{ ($ppdb->file && $ppdb->file->kk) ? 'blue-600' : 'gray-400' }} relative flex-1">
                <div class="rounded-full h-10 w-10 sm:h-12 sm:w-12 py-3 border-2 {{ ($ppdb->file && $ppdb->file->kk) ? 'border-blue-600 bg-blue-600 text-white' : 'border-gray-300 bg-white text-gray-500' }} flex items-center justify-center font-bold shadow-md z-10 text-sm sm:text-base">
                    3
                </div>
                <div class="absolute top-0 -ml-10 text-center mt-12 sm:mt-14 w-32 text-[10px] sm:text-xs font-bold uppercase">Berkas</div>
                <div class="flex-auto border-t-4 {{ ($ppdb->file && $ppdb->file->kk) ? 'border-blue-600' : 'border-gray-300' }} mx-2"></div>
            </div>

            <div class="flex items-center text-{{ $ppdb->status == 'approved' ? 'green-600' : 'gray-400' }} relative">
                <div class="rounded-full h-10 w-10 sm:h-12 sm:w-12 py-3 border-2 {{ $ppdb->status == 'approved' ? 'border-green-600 bg-green-600 text-white' : 'border-gray-300 bg-white text-gray-500' }} flex items-center justify-center font-bold shadow-md z-10 text-sm sm:text-base">
                    4
                </div>
                <div class="absolute top-0 -ml-10 text-center mt-12 sm:mt-14 w-32 text-[10px] sm:text-xs font-bold uppercase">Pengumuman</div>
            </div>
        </div>
    </div>
    <br class="hidden sm:block"><br>

    @if($ppdb->status == 'approved')
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl p-6 sm:p-8 mb-8 text-white shadow-lg transform hover:scale-[1.01] transition duration-300">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-center md:text-left">
                <div>
                    <h3 class="text-2xl sm:text-3xl font-extrabold mb-2">🎉 SELAMAT!</h3>
                    <p class="text-green-100 text-sm sm:text-lg">{{ $ppdb->message }}</p>
                </div>
                <a href="{{ route('siswa.cetak') }}" target="_blank" class="w-full md:w-auto bg-white text-green-700 font-bold py-3 px-6 rounded-full shadow-lg hover:bg-green-50 transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    CETAK BUKTI
                </a>
            </div>
        </div>
    @elseif($ppdb->status == 'rejected')
        <div class="bg-red-100 border-l-4 border-red-500 rounded-lg p-4 sm:p-6 mb-8 text-red-700 shadow-sm">
            <h3 class="text-lg sm:text-xl font-bold mb-1">Mohon Maaf</h3>
            <p class="text-sm sm:text-base">{{ $ppdb->message }}</p>
        </div>
    @elseif($ppdb->is_locked)
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 sm:p-6 mb-8 text-yellow-800 shadow-sm flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
            <div class="bg-yellow-100 p-3 rounded-full">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold">Data Sedang Diverifikasi</h3>
                <p class="text-sm">Data Anda telah dikunci. Harap pantau halaman ini secara berkala.</p>
            </div>
        </div>
    @endif


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
        
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gray-50 px-4 sm:px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                        <span>📝</span> Biodata
                    </h3>
                    @if($ppdb->is_locked)
                        <span class="bg-red-100 text-red-600 text-[10px] sm:text-xs font-bold px-2 py-1 rounded-full border border-red-200">TERKUNCI</span>
                    @else
                        <span class="bg-green-100 text-green-600 text-[10px] sm:text-xs font-bold px-2 py-1 rounded-full border border-green-200">EDIT</span>
                    @endif
                </div>
                
                <div class="p-4 sm:p-6">
                    <form action="{{ route('siswa.update') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $ppdb->nama_lengkap) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition text-sm py-2" {{ $ppdb->is_locked ? 'readonly' : '' }}>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">NISN</label>
                                <input type="text" value="{{ $ppdb->nisn }}" class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-500 cursor-not-allowed text-sm py-2" readonly>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $ppdb->tempat_lahir) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition text-sm py-2" {{ $ppdb->is_locked ? 'readonly' : '' }}>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $ppdb->tanggal_lahir) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition text-sm py-2" {{ $ppdb->is_locked ? 'readonly' : '' }}>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition text-sm py-2" {{ $ppdb->is_locked ? 'disabled' : '' }}>
                                    <option value="">Pilih...</option>
                                    <option value="L" {{ $ppdb->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ $ppdb->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Asal Sekolah</label>
                                <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah', $ppdb->asal_sekolah) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition text-sm py-2" {{ $ppdb->is_locked ? 'readonly' : '' }}>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                                <textarea name="alamat" rows="3" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition text-sm" {{ $ppdb->is_locked ? 'readonly' : '' }}>{{ old('alamat', $ppdb->alamat) }}</textarea>
                            </div>
                        </div>

                        @if(!$ppdb->is_locked)
                            <div class="mt-6">
                                <button type="submit" class="w-full sm:w-auto float-right bg-blue-600 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-blue-700 shadow-md transition transform active:scale-95">
                                    Simpan Biodata
                                </button>
                                <div class="clear-both"></div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gray-50 px-5 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        📂 Upload Dokumen
                    </h3>
                </div>
                <div class="p-5">
                    <form action="{{ route('siswa.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-4">
                            
                            @foreach([
                                'kk' => 'Kartu Keluarga', 
                                'pas_foto' => 'Pas Foto 3x4', 
                                'akte' => 'Akte Kelahiran',
                                'skhun' => 'Fotokopi SKHUN (Legalisir)', 
                                'ktp_ortu' => 'Fotokopi KTP Orang Tua',
                                'skkb' => 'Surat Kelakuan Baik'
                            ] as $field => $label)
                            
                            <div class="bg-white p-3 rounded border border-gray-200 shadow-sm hover:border-blue-300 transition">
                                <div class="flex justify-between items-center mb-2">
                                    <label class="text-[10px] font-bold uppercase text-gray-700">{{ $label }} <span class="text-red-500">*</span></label>
                                    @if($ppdb->file && $ppdb->file->$field)
                                        <a href="{{ asset('storage/' . $ppdb->file->$field) }}" target="_blank" class="text-blue-600 text-[10px] font-bold bg-blue-50 px-2 py-1 rounded flex items-center gap-1">
                                            ✅ Lihat
                                        </a>
                                    @else
                                        <span class="text-red-500 text-[10px] font-semibold bg-red-50 px-2 py-1 rounded">Wajib</span>
                                    @endif
                                </div>
                                <input type="file" name="{{ $field }}" class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700" {{ $ppdb->is_locked ? 'disabled' : '' }}>
                            </div>
                            @endforeach

                            <div class="pt-2 border-t border-dashed">
                                <p class="text-[10px] text-gray-400 mb-2 font-bold uppercase">Dokumen Pendukung (Opsional)</p>
                                @foreach(['kip' => 'KIP / PKH / KKS'] as $field => $label)
                                <div class="bg-white p-3 rounded border border-gray-200 shadow-sm">
                                    <label class="block text-[10px] font-bold uppercase text-gray-600 mb-1">{{ $label }}</label>
                                    <input type="file" name="{{ $field }}" class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200" {{ $ppdb->is_locked ? 'disabled' : '' }}>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        @if(!$ppdb->is_locked)
                            <button type="submit" class="w-full mt-4 bg-indigo-600 text-white px-4 py-2.5 rounded-lg font-bold hover:bg-indigo-700 shadow transition active:scale-95 text-sm flex justify-center items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Upload Dokumen
                            </button>
                        @endif
                    </form>
                </div>
            </div>

            @if(!$ppdb->is_locked)
            <div class="bg-orange-50 rounded-xl p-5 border border-orange-100 text-center shadow-sm">
                <h4 class="font-bold text-red-800 text-base mb-1">🚀 Siap Mengirim?</h4>
                <p class="text-xs text-red-600 mb-3 leading-relaxed">Pastikan data benar. Data yang dikunci <strong class="underline">TIDAK BISA DIUBAH</strong>.</p>
                
                <form action="{{ route('siswa.lock') }}" method="POST">
                    @csrf
                    <button type="submit" onclick="return confirm('Yakin ingin mengunci data? Data tidak bisa diedit lagi.')" class="w-full bg-red-600 text-white py-3 rounded-xl font-bold hover:bg-red-700 shadow-lg transition active:scale-95 text-sm">
                        🔒 KUNCI & KIRIM
                    </button>
                </form>
            </div>
            @endif

        </div>

    </div>

</x-app-layout>