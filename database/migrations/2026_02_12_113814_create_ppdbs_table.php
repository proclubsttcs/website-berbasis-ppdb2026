<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_ppdbs_table.php
public function up()
{
    Schema::create('ppdbs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // INI PENTING
        $table->string('nisn');
        $table->string('nama_lengkap');
        $table->string('tempat_lahir')->nullable();
        $table->date('tanggal_lahir')->nullable();
        $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
        $table->text('alamat')->nullable();
        $table->string('asal_sekolah')->nullable();
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->boolean('is_locked')->default(false);
        $table->text('message')->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('ppdbs');
}
};
