<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bimbingan extends Model
{
    use HasFactory;

    // --- TAMBAHKAN BARIS INI ---
    protected $table = 'bimbingan'; 
    // ---------------------------

    protected $guarded = ['id'];

    protected $casts = [
        'jadwal_bimbingan' => 'datetime',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }
}