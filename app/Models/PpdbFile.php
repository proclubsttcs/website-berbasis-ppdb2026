<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbFile extends Model
{
    use HasFactory;

    protected $fillable = [
    'ppdb_id', 
    'kk', 
    'pas_foto', 
    'akte', 
    'skhun',      // Baru
    'ktp_ortu',   // Baru
    'skkb',       // Baru
    'kip', 
    'pkh'
];

    public function ppdb()
    {
        return $this->belongsTo(Ppdb::class);
    }
}