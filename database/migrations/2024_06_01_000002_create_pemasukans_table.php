<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemasukans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('jenis_penjualan', ['lokal', 'daerah']);
            $table->string('nama_pelanggan');
            $table->decimal('kuantitas_kg', 10, 2);
            $table->string('daerah_tujuan')->nullable();
            $table->decimal('nominal', 15, 2);
            $table->enum('status', ['belum_diverifikasi', 'terverifikasi', 'perlu_diperbaiki'])
                  ->default('belum_diverifikasi');
            $table->text('catatan_penolakan')->nullable();
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemasukans');
    }
};
