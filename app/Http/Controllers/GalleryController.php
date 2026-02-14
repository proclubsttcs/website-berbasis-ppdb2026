<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // 1. Tampilkan Daftar Foto (Admin)
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    // 2. Halaman Form Upload
    public function create()
    {
        return view('admin.galleries.create');
    }

    // 3. Proses Simpan Foto Baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Upload ke folder 'public/galleries'
        $imagePath = $request->file('image')->store('galleries', 'public');

        Gallery::create([
            'title' => $request->title,
            'image' => $imagePath,
        ]);

        return redirect()->route('galleries.index')->with('success', 'Foto berhasil ditambahkan!');
    }

    // 4. Halaman Form Edit (Update Terbaru)
    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    // 5. Proses Update Foto (Update Terbaru)
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Boleh kosong kalau gak ganti foto
        ]);

        $data = [
            'title' => $request->title,
        ];

        // Cek apakah user upload foto baru?
        if ($request->hasFile('image')) {
            // Hapus foto lama biar server gak penuh
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }
            // Upload foto baru
            $data['image'] = $request->file('image')->store('galleries', 'public');
        }

        $gallery->update($data);

        return redirect()->route('galleries.index')->with('success', 'Foto galeri berhasil diperbarui!');
    }

    // 6. Proses Hapus
    public function destroy(Gallery $gallery)
    {
        // Hapus file fisik di penyimpanan
        if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }

        // Hapus data di database
        $gallery->delete();

        return redirect()->route('galleries.index')->with('success', 'Foto berhasil dihapus!');
    }
}