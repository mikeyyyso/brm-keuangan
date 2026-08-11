<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    protected $fillable = ['kategori', 'jenis', 'nominal_tarif'];

    /**
     * Mengambil data tarif berdasarkan kategori dan jenisnya.
     * Dipakai oleh Pengeluaran::hitungNominalProduksi() dan hitungNominalSopir().
     */
    public static function getTarif(string $kategori, string $jenis): ?self
    {
        return static::where('kategori', $kategori)->where('jenis', $jenis)->first();
    }
}
