<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    use HasFactory;
    
    // --- TAMBAHKAN BARIS INI ---
    protected $table = 'prestasi'; // Memaksa laravel membaca tabel 'prestasi' bukan 'prestasis'
    // ---------------------------

    protected $guarded = ['id'];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }
}