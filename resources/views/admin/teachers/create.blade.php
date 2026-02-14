<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Guru Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf 

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Nama Lengkap</label>
                            <input type="text" name="name" class="w-full border rounded p-2" required placeholder="Nama Guru">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">NIP</label>
                            <input type="text" name="nip" class="w-full border rounded p-2" placeholder="NIP">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-2 font-bold">Jabatan</label>
                            <select name="position" class="w-full border rounded p-2">
                                <option value="Guru Mapel">Guru Mapel</option>
                                <option value="Kepala Sekolah">Kepala Sekolah</option>
                                <option value="Staff TU">Staff TU</option>
                            </select>
                        </div>

                        <div class="mb-4">
    <label class="block mb-2 font-bold">Profil Singkat / Biodata</label>
    <textarea name="bio" rows="4" class="w-full border rounded p-2" placeholder="Tulis riwayat pendidikan atau profil guru disini..."></textarea>
</div>

                        <div class="mb-6">
                            <label class="block mb-2 font-bold">Foto</label>
                            <input type="file" name="photo" class="w-full border p-2">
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