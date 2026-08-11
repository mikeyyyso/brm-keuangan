<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarifs', function (Blueprint $table) {
            $table->id();
            $table->enum('kategori', ['produksi', 'perjalanan']);
            $table->string('jenis'); // giling|muat|bongkar  atau  bogor|garut|semarang|tasikmalaya|sukabumi
            $table->decimal('nominal_tarif', 15, 2);
            $table->timestamps();

            $table->unique(['kategori', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarifs');
    }
};
