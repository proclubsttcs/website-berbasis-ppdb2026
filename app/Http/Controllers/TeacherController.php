<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        // Ambil semua data guru, urutkan dari yang terbaru (latest)
        $teachers = \App\Models\Teacher::latest()->get();

        // Kirim variabel $teachers ke view
        return view('admin.teachers.index', compact('teachers'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi Data (Agar aman)
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:20',
            'position' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi file gambar
        ]);

        // 2. Siapkan data untuk disimpan (kecuali foto dulu)
     // Kita buang 'photo' (karena diurus manual) DAN '_token' (sampah sistem)
$data = $request->except(['photo', '_token']);

        // 3. Cek apakah ada file foto yang diupload?
        if ($request->hasFile('photo')) {
            // Upload ke folder: storage/app/public/teachers
            // Hasilnya path file, misal: "teachers/foto1.jpg"
            $fotoPath = $request->file('photo')->store('teachers', 'public');
            
            // Masukkan path tadi ke array data
            $data['photo'] = $fotoPath;
        }

        // 4. Simpan ke Database
        \App\Models\Teacher::create($data);

        // 5. Kembali ke halaman index dengan pesan sukses
        return redirect()->route('teachers.index')->with('success', 'Data Guru berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\Teacher $teacher)
    {
        // Kita kirim data guru ($teacher) ke view edit
        return view('admin.teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Teacher $teacher)
    {
        // 1. Validasi (Foto boleh null/kosong saat edit)
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:20',
            'position' => 'required|string',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 2. Ambil data inputan selain foto dan token
        $data = $request->except(['photo', '_token', '_method']);

        // 3. Cek apakah ada file foto BARU yang diupload?
        if ($request->hasFile('photo')) {
            
            // Hapus foto LAMA jika ada di storage
            if ($teacher->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($teacher->photo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($teacher->photo);
            }

            // Upload foto BARU
            $fotoPath = $request->file('photo')->store('teachers', 'public');
            
            // Masukkan path baru ke database
            $data['photo'] = $fotoPath;
        }

        // 4. Update data ke database
        $teacher->update($data);

        // 5. Kembali ke halaman index
        return redirect()->route('teachers.index')->with('success', 'Data Guru berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(\App\Models\Teacher $teacher)
    {
        // 1. Hapus file foto jika ada
        if ($teacher->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($teacher->photo)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($teacher->photo);
        }

        // 2. Hapus data dari database
        $teacher->delete();

        // 3. Kembali dengan pesan
        return redirect()->route('teachers.index')->with('success', 'Data berhasil dihapus');
    }
}
