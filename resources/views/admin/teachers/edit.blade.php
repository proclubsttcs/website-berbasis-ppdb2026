<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Guru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf 
                        @method('PUT') <div class="mb-4">
                            <label class="block mb-2 font-bold">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="w-full border rounded p-2" required>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">NIP</label>
                            <input type="text" name="nip" value="{{ old('nip', $teacher->nip) }}" class="w-full border rounded p-2">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Jabatan</label>
                            <select name="position" class="w-full border rounded p-2">
                                <option value="Guru Mapel" {{ $teacher->position == 'Guru Mapel' ? 'selected' : '' }}>Guru Mapel</option>
                                <option value="Kepala Sekolah" {{ $teacher->position == 'Kepala Sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                                <option value="Staff TU" {{ $teacher->position == 'Staff TU' ? 'selected' : '' }}>Staff TU</option>
                            </select>
                        </div>

<div class="mb-4">
    <label class="block mb-2 font-bold">Profil Singkat / Biodata</label>
    <textarea name="bio" rows="4" class="w-full border rounded p-2">{{ old('bio', $teacher->bio) }}</textarea>
</div>

                        <div class="mb-6">
                            <label class="block mb-2 font-bold">Foto Baru (Opsional)</label>
                            
                            @if($teacher->photo)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $teacher->photo) }}" alt="Foto Lama" class="w-20 h-20 object-cover rounded border">
                                    <p class="text-xs text-gray-500">Foto saat ini</p>
                                </div>
                            @endif

                            <input type="file" name="photo" class="w-full border p-2">
                            <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti foto.</p>
                        </div>

                      <div class="flex gap-4">
                            <button type="submit" class="bg-black text-white px-6 py-2 rounded font-bold hover:bg-gray-800">
                                SIMPAN DATA
                            </button>
                            
                            <a href="{{ route('teachers.index') }}" class="bg-black text-white px-6 py-2 rounded font-bold hover:bg-gray-800">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>