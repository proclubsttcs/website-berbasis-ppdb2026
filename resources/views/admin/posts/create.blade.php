<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tulis Berita Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf 

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Judul Berita</label>
                            <input type="text" name="title" class="w-full border rounded p-2" required placeholder="Contoh: Kegiatan Upacara Hari Senin">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Kategori</label>
                            <select name="category" class="w-full border rounded p-2">
                                <option value="berita">Berita Sekolah</option>
                                <option value="artikel">Artikel Edukasi</option>
                                <option value="pengumuman">Pengumuman</option>
                                <option value="prestasi">Prestasi Siswa</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Isi Berita</label>
                            <textarea name="content" rows="10" class="w-full border rounded p-2" required placeholder="Tulis isi berita lengkap di sini..."></textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block mb-2 font-bold">Gambar Utama (Opsional)</label>
                            <input type="file" name="image" class="w-full border p-2">
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Maksimal 2MB.</p>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="bg-black text-white px-6 py-2 rounded font-bold hover:bg-gray-800">
                                PUBLISH BERITA
                            </button>
                            
                            <a href="{{ route('posts.index') }}" class="py-2 text-gray-600 underline">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>