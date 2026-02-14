<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PpdbSiswaController;
use App\Http\Controllers\PpdbAdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB; // <--- WAJIB ADA (Untuk Grafik)

// === IMPORT MODEL (WAJIB ADA AGAR TIDAK ERROR) ===
use App\Models\Teacher;
use App\Models\Post;
use App\Models\Gallery;
use App\Models\Ppdb;
// =================================================

/*
|--------------------------------------------------------------------------
| AREA PUBLIK (Bisa Diakses Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita/{slug}', [HomeController::class, 'show'])->name('posts.show');
Route::get('/guru', [HomeController::class, 'teachers'])->name('public.teachers');
Route::get('/guru/detail/{id}', [HomeController::class, 'showTeacher'])->name('teachers.show.public');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('public.gallery');
/*
|--------------------------------------------------------------------------
| AREA ADMIN & DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    
    // LOGIKA DASHBOARD ADMIN
    if (auth()->check() && auth()->user()->role == 'admin') {
        $totalGuru = Teacher::count();
        $totalBerita = Post::count();
        $totalGaleri = Gallery::count();
        $totalSiswa = Ppdb::count();

        // Data Grafik Status
        $grafikStatus = Ppdb::select('status', DB::raw('count(*) as total'))
                            ->groupBy('status')
                            ->pluck('total', 'status')->toArray();
        
        // Data Grafik Gender
        $grafikGender = Ppdb::select('jenis_kelamin', DB::raw('count(*) as total'))
                            ->groupBy('jenis_kelamin')
                            ->pluck('total', 'jenis_kelamin')->toArray();

        return view('dashboard', compact(
            'totalGuru', 'totalBerita', 'totalGaleri', 'totalSiswa', 
            'grafikStatus', 'grafikGender'
        ));
    }

    // LOGIKA DASHBOARD SISWA / UMUM
    return view('dashboard');
    
})->middleware(['auth', 'verified'])->name('dashboard');

// Group Auth (Login Diperlukan)
Route::middleware('auth')->group(function () {
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // === FITUR UTAMA (GURU, BERITA, GALERI) ===
    Route::resource('teachers', TeacherController::class);
    Route::resource('posts', PostController::class)->except(['show']);
    Route::resource('galleries', GalleryController::class);
});

/*
|--------------------------------------------------------------------------
| AREA KHUSUS PPDB (Sistem Baru)
|--------------------------------------------------------------------------
*/

// 1. Role Siswa
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [PpdbSiswaController::class, 'dashboard'])->name('dashboard');
    Route::post('/update', [PpdbSiswaController::class, 'update'])->name('update');
    Route::post('/upload', [PpdbSiswaController::class, 'upload'])->name('upload');
    Route::post('/lock', [PpdbSiswaController::class, 'lock'])->name('lock');
    Route::get('/cetak', [PpdbSiswaController::class, 'cetak'])->name('cetak');
});

// 2. Role Admin (Khusus PPDB)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/ppdb/laporan', [PpdbAdminController::class, 'laporan'])->name('ppdb.laporan');
    Route::get('/ppdb', [PpdbAdminController::class, 'index'])->name('ppdb.index');
    Route::get('/ppdb/{id}', [PpdbAdminController::class, 'show'])->name('ppdb.show');
    Route::post('/ppdb/{id}', [PpdbAdminController::class, 'verifikasi'])->name('ppdb.verifikasi');
});

require __DIR__.'/auth.php';