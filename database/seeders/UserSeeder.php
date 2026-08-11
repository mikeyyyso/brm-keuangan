<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Bapak Didin',
            'username' => 'pemilik',
            'password' => Hash::make('password123'),
            'role' => 'pemilik',
        ]);

        User::create([
            'nama' => 'Staf Keuangan',
            'username' => 'keuangan',
            'password' => Hash::make('password123'),
            'role' => 'bagian_keuangan',
        ]);
    }
}
