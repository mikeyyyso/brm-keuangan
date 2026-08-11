<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('kategori', ['bahan_baku', 'biaya_produksi', 'upah_sopir', 'operasional_lain']);
            $table->enum('jenis_produksi', ['giling', 'muat', 'bongkar'])->nullable();
            $table->decimal('jumlah_kg', 10, 2)->nullable();
            $table->string('jenis_perjalanan')->nullable();
            $table->foreignId('id_tarif')->nullable()->constrained('tarifs')->nullOnDelete();
            $table->decimal('nominal', 15, 2);
            $table->string('keterangan')->nullable();
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
    }
};
