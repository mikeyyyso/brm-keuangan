<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kasbon extends Model
{
    protected $fillable = ['id_karyawan', 'tanggal', 'nominal', 'sisa', 'keterangan'];

    protected $casts = [
        'nominal' => 'decimal:2',
        'sisa' => 'decimal:2',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }

    /**
     * Memotong kasbon karyawan secara otomatis dari nominal gaji.
     * Mengurangi nominal sisa kasbon karyawan dimulai dari kasbon terlama.
     */
    public static function potongKasbon(int $idKaryawan, float $amount): float
    {
        if ($amount <= 0) {
            return 0;
        }

        // Ambil kasbon karyawan yang sisanya masih > 0, urutkan dari tanggal terlama
        $kasbons = static::where('id_karyawan', $idKaryawan)
            ->where('sisa', '>', 0)
            ->orderBy('tanggal')
            ->get();

        $remainingToDeduct = $amount;
        $totalDeducted = 0;

        foreach ($kasbons as $k) {
            if ($remainingToDeduct <= 0) {
                break;
            }

            $currentSisa = (float) $k->sisa;

            if ($currentSisa >= $remainingToDeduct) {
                $k->decrement('sisa', $remainingToDeduct);
                $totalDeducted += $remainingToDeduct;
                $remainingToDeduct = 0;
            } else {
                $remainingToDeduct -= $currentSisa;
                $totalDeducted += $currentSisa;
                $k->update(['sisa' => 0]);
            }
        }

        return $totalDeducted;
    }
}
