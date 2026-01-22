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
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('password');
        // Role: 4 Aktor
        $table->enum('role', ['admin', 'dosen', 'mahasiswa', 'orang_tua'])->default('mahasiswa');
        // Identitas tambahan
        $table->string('identity_number')->nullable(); // NIM / NIP
        // Relasi (Hanya terisi jika dia mahasiswa)
        $table->unsignedBigInteger('dosen_wali_id')->nullable(); 
        $table->unsignedBigInteger('orang_tua_id')->nullable(); 
        $table->rememberToken();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
