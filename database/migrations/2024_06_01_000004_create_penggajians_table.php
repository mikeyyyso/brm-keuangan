<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penggajians', function (Blueprint $table) {
            $table->id();
            $table->date('periode');
            $table->enum('kategori', ['produksi', 'sopir']);
            $table->integer('jumlah_karyawan_bekerja')->nullable();
            $table->decimal('nominal_per_orang', 15, 2)->nullable();
            $table->decimal('nominal', 15, 2);
            $table->enum('status', ['telah_dibayarkan'])->default('telah_dibayarkan');
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['periode', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggajians');
    }
};
