<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $karyawans = [
            // Karyawan Produksi / Muat / Bongkar
            ['nama' => 'Ahmad', 'jenis' => 'produksi', 'gaji_tetap' => null, 'status_aktif' => true],
            ['nama' => 'Budi', 'jenis' => 'produksi', 'gaji_tetap' => null, 'status_aktif' => true],
            ['nama' => 'Candra', 'jenis' => 'produksi', 'gaji_tetap' => null, 'status_aktif' => true],
            ['nama' => 'Dedi', 'jenis' => 'produksi', 'gaji_tetap' => null, 'status_aktif' => true],
            
            // Sopir
            ['nama' => 'Joko (Sopir)', 'jenis' => 'sopir', 'gaji_tetap' => null, 'status_aktif' => true],
            ['nama' => 'Eko (Sopir)', 'jenis' => 'sopir', 'gaji_tetap' => null, 'status_aktif' => true],
            ['nama' => 'Wawan (Sopir)', 'jenis' => 'sopir', 'gaji_tetap' => null, 'status_aktif' => true],
            
            // Kepala Gudang
            ['nama' => 'Pak Bambang', 'jenis' => 'kepala_gudang', 'gaji_tetap' => 150000.00, 'status_aktif' => true], // Gaji tetap Rp 150.000 / hari kerja
        ];

        foreach ($karyawans as $k) {
            Karyawan::create($k);
        }
    }
}
