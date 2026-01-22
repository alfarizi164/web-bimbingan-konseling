<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Menggunakan Raw SQL karena mengubah ENUM di Laravel butuh paket tambahan doctrine/dbal
        // Kita gunakan cara native MySQL agar lebih aman dan cepat tanpa install paket
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'dosen', 'mahasiswa', 'orang_tua', 'kaprodi') NOT NULL DEFAULT 'mahasiswa'");
    }

    public function down()
    {
        // Kembalikan ke semula jika rollback
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'dosen', 'mahasiswa', 'orang_tua') NOT NULL DEFAULT 'mahasiswa'");
    }
};