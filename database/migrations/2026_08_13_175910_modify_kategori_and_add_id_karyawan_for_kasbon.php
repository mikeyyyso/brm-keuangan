<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pemasukans', function (Blueprint $table) {
            if (!Schema::hasColumn('pemasukans', 'id_karyawan')) {
                $table->foreignId('id_karyawan')->nullable()->constrained('karyawans')->nullOnDelete();
            }
        });

        // Modify enum for pemasukans
        DB::statement("ALTER TABLE pemasukans MODIFY COLUMN kategori ENUM('penjualan', 'hibah', 'tambah_modal', 'pelunasan_kasbon') NOT NULL");

        // Modify enum for pengeluarans
        DB::statement("ALTER TABLE pengeluarans MODIFY COLUMN kategori ENUM('bahan_baku', 'biaya_produksi', 'upah_sopir', 'kasbon', 'operasional_lain') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert enum for pengeluarans
        DB::statement("ALTER TABLE pengeluarans MODIFY COLUMN kategori ENUM('bahan_baku', 'biaya_produksi', 'upah_sopir', 'operasional_lain') NOT NULL");

        // Revert enum for pemasukans
        DB::statement("ALTER TABLE pemasukans MODIFY COLUMN kategori ENUM('penjualan', 'hibah', 'tambah_modal') NOT NULL");

        Schema::table('pemasukans', function (Blueprint $table) {
            $table->dropForeign(['id_karyawan']);
            $table->dropColumn('id_karyawan');
        });
    }
};
