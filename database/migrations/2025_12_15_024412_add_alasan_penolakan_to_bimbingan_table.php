<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bimbingan', function (Blueprint $table) {
            // Tambah kolom teks setelah kolom status
            $table->text('alasan_penolakan')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('bimbingan', function (Blueprint $table) {
            $table->dropColumn('alasan_penolakan');
        });
    }
};