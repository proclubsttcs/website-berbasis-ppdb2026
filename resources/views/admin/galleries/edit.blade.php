<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Foto Galeri') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <form action="{{ route('galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block mb-2 font-bold text-gray-700">Judul Foto</label>
                        <input type="text" name="title" value="{{ old('title', $gallery->title) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                    </div>

                    <div class="mb-6">
                        <label class="block mb-2 font-bold text-gray-700">Ganti Foto (Opsional)</label>
                        
                        <div class="mb-4">
                            <span class="block text-xs text-gray-500 mb-1">Foto Saat Ini:</span>
                            <img src="{{ asset('storage/' . $gallery->image) }}" class="h-32 rounded-lg border shadow-sm">
                        </div>

                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4">
                            <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-xs text-gray-400 mt-2">Biarkan kosong jika tidak ingin mengubah foto.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-md transition">
                            Update Galeri
                        </button>
                        <a href="{{ route('galleries.index') }}" class="text-gray-600 hover:text-gray-900 underline">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>