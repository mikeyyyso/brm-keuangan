<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $fillable = [
        'tanggal', 'kategori', 'jenis_produksi', 'jumlah_kg', 'jenis_perjalanan',
        'id_tarif', 'id_karyawan', 'nominal', 'keterangan', 'id_user',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function tarif()
    {
        return $this->belongsTo(Tarif::class, 'id_tarif');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }

    /**
     * Hitung nominal biaya produksi (giling/muat/bongkar) = jumlah kg x tarif per kg.
     * Nominal & id_tarif hasilnya disimpan (dikunci) ke baris transaksi,
     * jadi kalau tarif berubah nanti, transaksi lama tidak ikut berubah.
     */
    public static function hitungNominalProduksi(string $jenisProduksi, float $jumlahKg): array
    {
        $tarif = Tarif::getTarif('produksi', $jenisProduksi);

        if (!$tarif) {
            throw new \Exception("Tarif untuk jenis produksi '{$jenisProduksi}' belum diatur di menu Tarif.");
        }

        return [
            'nominal' => $jumlahKg * $tarif->nominal_tarif,
            'id_tarif' => $tarif->id,
        ];
    }

    /**
     * Hitung nominal upah sopir = tarif flat berdasarkan jenis perjalanan (tujuan).
     */
    public static function hitungNominalSopir(string $jenisPerjalanan): array
    {
        $tarif = Tarif::getTarif('perjalanan', $jenisPerjalanan);

        if (!$tarif) {
            throw new \Exception("Tarif untuk perjalanan '{$jenisPerjalanan}' belum diatur di menu Tarif.");
        }

        return [
            'nominal' => $tarif->nominal_tarif,
            'id_tarif' => $tarif->id,
        ];
    }
}
