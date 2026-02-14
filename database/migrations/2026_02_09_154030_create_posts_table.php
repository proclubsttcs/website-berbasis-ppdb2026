<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul Berita
            $table->string('slug')->unique(); // Judul ramah URL (contoh: juara-lomba-matematika)
            $table->text('content'); // Isi berita panjang
            $table->string('image')->nullable(); // Gambar utama (Boleh kosong)
            $table->enum('category', ['berita', 'artikel', 'pengumuman', 'prestasi']); // Pilihan kategori
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
