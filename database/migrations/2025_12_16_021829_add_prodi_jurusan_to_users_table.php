<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom setelah identity_number
            $table->string('program_studi')->nullable()->after('identity_number'); // D3, D4, S1, S2
            $table->string('jurusan')->nullable()->after('program_studi'); // Nama Jurusan
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['program_studi', 'jurusan']);
        });
    }
};