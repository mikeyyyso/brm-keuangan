<?php
// GANTI ISI FILE MIGRATION create_users_table BAWAAN LARAVEL DENGAN ISI INI
// (nama file boleh tetap yang bawaan Laravel, yang penting isinya diganti)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role', ['pemilik', 'bagian_keuangan']);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
