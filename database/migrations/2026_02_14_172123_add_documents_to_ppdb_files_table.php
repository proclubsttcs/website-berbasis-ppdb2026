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
    Schema::table('ppdb_files', function (Blueprint $table) {
        $table->string('skhun')->nullable()->after('akte');
        $table->string('ktp_ortu')->nullable()->after('skhun');
        $table->string('skkb')->nullable()->after('ktp_ortu');
    });
}

public function down()
{
    Schema::table('ppdb_files', function (Blueprint $table) {
        $table->dropColumn(['skhun', 'ktp_ortu', 'skkb']);
    });
}
};
