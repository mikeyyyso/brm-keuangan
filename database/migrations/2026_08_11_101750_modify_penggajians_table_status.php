<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penggajians', function (Blueprint $table) {
            // Ubah tipe kolom dari enum ke string agar lebih fleksibel di MySQL & SQLite
            $table->string('status')->default('diproses')->change();
            $table->string('kategori')->change();
        });
    }

    public function down(): void
    {
        Schema::table('penggajians', function (Blueprint $table) {
            // Kembali ke tipe lama tidak direkomendasikan jika ada data baru yang masuk.
            // Tipe string tetap aman dan kompatibel dengan data lama.
        });
    }
};
