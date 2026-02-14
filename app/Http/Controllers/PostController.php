<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        // Ambil data berita terbaru
        $posts = \App\Models\Post::latest()->get();
        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
   public function create()
    {
        return view('admin.posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 2. Siapkan Data (Slug dibuat otomatis dari Title)
        $data = $request->except(['image', '_token']);
        $data['slug'] = Str::slug($request->title); // <--- Magic Slug

        // 3. Upload Gambar (Jika ada)
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        // 4. Simpan
        \App\Models\Post::create($data);

        // 5. Redirect
        return redirect()->route('posts.index')->with('success', 'Berita berhasil diterbitkan!');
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
   public function edit(\App\Models\Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Post $post)
    {
        // 1. Validasi
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 2. Ambil data input
        $data = $request->except(['image', '_token', '_method']);
        
        // Update slug jika judul berubah
        $data['slug'] = Str::slug($request->title);

        // 3. Cek Gambar Baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($post->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($post->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($post->image);
            }
            // Upload baru
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        // 4. Update Database
        $post->update($data);

        return redirect()->route('posts.index')->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(\App\Models\Post $post)
    {
        // 1. Hapus file gambar
        if ($post->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($post->image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($post->image);
        }

        // 2. Hapus data
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Berita berhasil dihapus!');
    }
}
