<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Teacher;
use App\Models\Gallery;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function index()
    {
        // 1. Berita (3 Terakhir)
        $posts = Post::latest()->take(3)->get();
        
        // 2. Guru (Semua)
        $teachers = Teacher::all();

        // 3. Galeri (6 Terakhir untuk Halaman Depan)
        $galleries = Gallery::latest()->take(6)->get(); // <--- TAMBAHAN BARU

        // 4. Statistik
        $totalGuru = Teacher::count();
        $totalBerita = Post::count();

        return view('welcome', compact('posts', 'teachers', 'galleries', 'totalGuru', 'totalBerita'));
    }

    // --- FUNGSI BARU UNTUK HALAMAN GALERI LENGKAP ---
    public function gallery()
    {
        $galleries = Gallery::latest()->get();
        return view('gallery', compact('galleries'));
    }

    // --- TAMBAHKAN FUNGSI INI ---
    public function show($slug)
    {
        // Cari berita berdasarkan slug
        // firstOrFail artinya: Jika tidak ketemu, tampilkan halaman 404 Error
        $post = Post::where('slug', $slug)->firstOrFail();

        return view('post-detail', compact('post'));
    }

    // FUNGSI BARU: Halaman Daftar Guru
    public function teachers()
    {
        // Ambil semua data guru
        $teachers = Teacher::all();
        
        // Kirim ke view 'teachers'
        return view('teachers', compact('teachers'));
    }

    // Fungsi untuk menampilkan Detail Guru
    public function showTeacher($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('teacher-detail', compact('teacher'));
    }

}