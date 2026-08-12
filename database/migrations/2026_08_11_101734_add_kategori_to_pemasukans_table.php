<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemasukans', function (Blueprint $table) {
            $table->enum('kategori', ['penjualan', 'hibah', 'tambah_modal'])->default('penjualan')->after('tanggal');
            $table->string('sumber_dana')->nullable()->after('daerah_tujuan');
            $table->text('keterangan')->nullable()->after('sumber_dana');
            
            // Ubah kolom bawaan agar bisa null untuk kategori non-penjualan
            $table->enum('jenis_penjualan', ['lokal', 'daerah'])->nullable()->change();
            $table->string('nama_pelanggan')->nullable()->change();
            $table->decimal('kuantitas_kg', 10, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pemasukans', function (Blueprint $table) {
            // Kita drop kolom baru
            $table->dropColumn(['kategori', 'sumber_dana', 'keterangan']);
            
            // Kembalikan kolom bawaan ke non-nullable
            // Catatan: Jika ada data kosong, pengembalian ke non-nullable akan error saat rollback.
            $table->enum('jenis_penjualan', ['lokal', 'daerah'])->nullable(false)->change();
            $table->string('nama_pelanggan')->nullable(false)->change();
            $table->decimal('kuantitas_kg', 10, 2)->nullable(false)->change();
        });
    }
};
