<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Berita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf 
                        @method('PUT') 

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Judul Berita</label>
                            <input type="text" name="title" value="{{ old('title', $post->title) }}" class="w-full border rounded p-2" required>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Kategori</label>
                            <select name="category" class="w-full border rounded p-2">
                                <option value="berita" {{ $post->category == 'berita' ? 'selected' : '' }}>Berita Sekolah</option>
                                <option value="artikel" {{ $post->category == 'artikel' ? 'selected' : '' }}>Artikel Edukasi</option>
                                <option value="pengumuman" {{ $post->category == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                                <option value="prestasi" {{ $post->category == 'prestasi' ? 'selected' : '' }}>Prestasi Siswa</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Isi Berita</label>
                            <textarea name="content" rows="10" class="w-full border rounded p-2" required>{{ old('content', $post->content) }}</textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block mb-2 font-bold">Gambar Baru (Opsional)</label>
                            
                            @if($post->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $post->image) }}" class="w-32 rounded border">
                                    <p class="text-xs text-gray-500">Gambar saat ini</p>
                                </div>
                            @endif

                            <input type="file" name="image" class="w-full border p-2">
                            <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti gambar.</p>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded font-bold hover:bg-gray-700">
                                UPDATE BERITA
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