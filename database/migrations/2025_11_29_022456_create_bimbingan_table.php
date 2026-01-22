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
    Schema::create('bimbingan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('mahasiswa_id')->constrained('users');
        $table->foreignId('dosen_id')->constrained('users');
        
        $table->dateTime('jadwal_bimbingan');
        $table->enum('tipe', ['online', 'offline']);
        $table->enum('status', ['diajukan', 'disetujui', 'selesai', 'ditolak'])->default('diajukan');
        
        // Rekam Jejak (Diisi Dosen setelah selesai)
        $table->text('permasalahan')->nullable();
        $table->text('solusi')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bimbingan');
    }
};
