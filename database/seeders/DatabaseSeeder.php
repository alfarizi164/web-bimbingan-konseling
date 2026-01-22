<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Bimbingan;
use App\Models\Prestasi;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. BUAT AKUN ADMIN
        User::create([
            'name' => 'Admin Akademik',
            'email' => 'admin@ulbi.ac.id',
            'password' => Hash::make('password'), // passwordnya: password
            'role' => 'admin',
            'identity_number' => 'ADM001'
        ]);

        // 2. BUAT AKUN DOSEN WALI
        $dosen = User::create([
            'name' => 'Bapak Dosen Wali',
            'email' => 'dosen@ulbi.ac.id',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'identity_number' => '11223344' // NIDN
        ]);

        // 3. BUAT AKUN ORANG TUA
        $ortu = User::create([
            'name' => 'Ibu Orang Tua',
            'email' => 'ortu@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'orang_tua',
            'identity_number' => null
        ]);

        // 4. BUAT AKUN MAHASISWA
        // Disini kita hubungkan Mahasiswa dengan Dosen dan Ortu di atas
        $mahasiswa = User::create([
            'name' => 'Mahasiswa Bimbingan',
            'email' => 'mhs@ulbi.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'identity_number' => '71422001', // NPM/NIM
            'dosen_wali_id' => $dosen->id,   // Terhubung ke $dosen
            'orang_tua_id' => $ortu->id      // Terhubung ke $ortu
        ]);

        // ---------------------------------------------------
        // TAMBAHAN DATA DUMMY AGAR WEBSITE TIDAK KOSONG
        // ---------------------------------------------------

        // 5. Buat Contoh Data Prestasi
        Prestasi::create([
            'mahasiswa_id' => $mahasiswa->id,
            'judul' => 'Juara 1 Lomba Web Design',
            'deskripsi' => 'Lomba tingkat nasional yang diadakan oleh Universitas X',
            'file_bukti' => 'sertifikat_dummy.pdf', // Ceritanya ini nama file
            'status' => 'pending' // Status menunggu persetujuan dosen/admin
        ]);

        // 6. Buat Contoh Jadwal Bimbingan (Offline)
        Bimbingan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen->id,
            'jadwal_bimbingan' => now()->addDays(2), // Jadwal 2 hari lagi
            'tipe' => 'offline',
            'status' => 'diajukan', // Status baru mengajukan
            'permasalahan' => null,
            'solusi' => null
        ]);

        // 7. Buat Contoh Jadwal Bimbingan (Yang Sudah Selesai/Histori)
        Bimbingan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen->id,
            'jadwal_bimbingan' => now()->subDays(7), // 7 hari yang lalu
            'tipe' => 'online',
            'status' => 'selesai',
            'permasalahan' => 'Kesulitan menentukan judul TA',
            'solusi' => 'Disarankan mengambil topik Logistik Halal'
        ]);
    }
}