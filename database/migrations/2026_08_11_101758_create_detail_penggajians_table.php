<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penggajians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_penggajian')->constrained('penggajians')->cascadeOnDelete();
            $table->foreignId('id_karyawan')->constrained('karyawans')->cascadeOnDelete();
            $table->decimal('nominal_kotor', 15, 2);
            $table->decimal('potongan_kasbon', 15, 2);
            $table->decimal('nominal_bersih', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penggajians');
    }
};
