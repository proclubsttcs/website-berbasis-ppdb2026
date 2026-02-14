<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat 1 Akun Admin
        User::create([
            'name' => 'Admin MTs',
            'email' => 'admin@mts.com',
            'password' => Hash::make('password123'), // Password admin
        ]);
        
        // Opsional: Buat dummy data guru nanti disini
    }
}