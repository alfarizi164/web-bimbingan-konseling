<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * Kolom-kolom ini boleh diisi secara massal (create/update)
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',             // admin, dosen, mahasiswa, orang_tua, kaprodi
        'status',           // aktif, alumni
        'identity_number',  // NIM / NIDN
        'program_studi',    // D3, D4, S1, S2
        'jurusan',          // Nama Jurusan Lengkap
        'dosen_wali_id',    // Relasi ke Dosen
        'orang_tua_id',     // Relasi ke Orang Tua
        'otp_code',         // Kode OTP Email
        'otp_expires_at',   // Waktu Kadaluarsa OTP
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'otp_expires_at' => 'datetime',
        ];
    }

    // --- DEFINISI RELASI ANTAR TABEL ---

    // 1. Relasi Mahasiswa ke Dosen Wali (Many-to-One)
    // Satu mahasiswa punya satu dosen wali
    public function dosenWali()
    {
        return $this->belongsTo(User::class, 'dosen_wali_id');
    }

    // 2. Relasi Mahasiswa ke Orang Tua (Many-to-One)
    // Satu mahasiswa punya satu akun orang tua (dalam konteks sistem ini)
    public function orangTua()
    {
        return $this->belongsTo(User::class, 'orang_tua_id');
    }

    // 3. Relasi Dosen ke Mahasiswa Bimbingan (One-to-Many)
    // Satu dosen membimbing banyak mahasiswa
    public function mahasiswaBimbingan()
    {
        return $this->hasMany(User::class, 'dosen_wali_id');
    }

    // 4. Relasi User ke Prestasi (One-to-Many)
    public function prestasis()
    {
        return $this->hasMany(Prestasi::class, 'mahasiswa_id');
    }

    // 5. Relasi User ke Bimbingan (One-to-Many)
    public function bimbingans()
    {
        return $this->hasMany(Bimbingan::class, 'mahasiswa_id');
    }
}