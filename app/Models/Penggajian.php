<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penggajian extends Model
{
    protected $fillable = [
        'periode', 'kategori', 'jumlah_karyawan_bekerja',
        'nominal_per_orang', 'nominal', 'status', 'id_user',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function details()
    {
        return $this->hasMany(DetailPenggajian::class, 'id_penggajian');
    }

    /**
     * Jumlahkan seluruh biaya_produksi (giling+muat+bongkar) pada tanggal tsb,
     * lalu bagi rata ke jumlah karyawan yang bekerja hari itu.
     */
    public static function hitungUpahProduksi(string $periode, int $jumlahKaryawan): array
    {
        $total = Pengeluaran::where('tanggal', $periode)
            ->where('kategori', 'biaya_produksi')
            ->sum('nominal');

        $perOrang = $jumlahKaryawan > 0 ? $total / $jumlahKaryawan : 0;

        return [
            'nominal' => $total,
            'nominal_per_orang' => $perOrang,
        ];
    }

    /**
     * Jumlahkan seluruh upah_sopir pada tanggal tsb (tanpa dibagi rata,
     * karena setiap trip sudah punya nominal masing-masing dari Tarif).
     */
    public static function hitungUpahSopir(string $periode): float
    {
        return (float) Pengeluaran::where('tanggal', $periode)
            ->where('kategori', 'upah_sopir')
            ->sum('nominal');
    }
}
