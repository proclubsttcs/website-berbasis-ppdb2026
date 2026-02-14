<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    // KITA TAMBAHKAN INI:
    // Kolom mana saja yang boleh diisi lewat form?
    protected $fillable = [
        'name',
        'nip',
        'position',
        'bio',
        'photo',
    ];
}