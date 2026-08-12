<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $fillable = ['nama', 'jenis', 'gaji_tetap', 'status_aktif'];

    protected $casts = [
        'status_aktif' => 'boolean',
        'gaji_tetap' => 'decimal:2',
    ];

    public function kasbons()
    {
        return $this->hasMany(Kasbon::class, 'id_karyawan');
    }

    public function detailPenggajians()
    {
        return $this->hasMany(DetailPenggajian::class, 'id_karyawan');
    }

    public function pengeluarans()
    {
        return $this->hasMany(Pengeluaran::class, 'id_karyawan');
    }
}
