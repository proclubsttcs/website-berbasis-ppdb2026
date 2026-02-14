<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_xx_xx_add_role_and_nisn_to_users_table.php
public function up()
{
    Schema::table('users', function (Blueprint $table) {
        // Role: admin (default system) atau siswa
        $table->string('role')->default('siswa')->after('email'); 
        $table->string('nisn')->nullable()->unique()->after('role'); // Untuk login siswa
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'nisn']);
    });
}
};
