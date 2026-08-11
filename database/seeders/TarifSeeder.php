<?php

namespace Database\Seeders;

use App\Models\Tarif;
use Illuminate\Database\Seeder;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        $tarifs = [
            ['kategori' => 'produksi', 'jenis' => 'giling', 'nominal_tarif' => 75],
            ['kategori' => 'produksi', 'jenis' => 'muat', 'nominal_tarif' => 15],
            ['kategori' => 'produksi', 'jenis' => 'bongkar', 'nominal_tarif' => 15],
            ['kategori' => 'perjalanan', 'jenis' => 'bogor', 'nominal_tarif' => 700000],
            ['kategori' => 'perjalanan', 'jenis' => 'garut', 'nominal_tarif' => 800000],
            ['kategori' => 'perjalanan', 'jenis' => 'semarang', 'nominal_tarif' => 900000],
            ['kategori' => 'perjalanan', 'jenis' => 'tasikmalaya', 'nominal_tarif' => 700000],
            ['kategori' => 'perjalanan', 'jenis' => 'sukabumi', 'nominal_tarif' => 700000],
        ];

        foreach ($tarifs as $t) {
            Tarif::create($t);
        }
    }
}
