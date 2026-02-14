<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('ppdb_files', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ppdb_id')->constrained('ppdbs')->onDelete('cascade');
        $table->string('kk')->nullable();
        $table->string('pas_foto')->nullable();
        $table->string('akte')->nullable();
        $table->string('pkh')->nullable();
        $table->string('kip')->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('ppdb_files');
}
};
