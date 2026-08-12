<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenggajian extends Model
{
    protected $fillable = [
        'id_penggajian', 'id_karyawan', 'nominal_kotor',
        'potongan_kasbon', 'nominal_bersih'
    ];

    protected $casts = [
        'nominal_kotor' => 'decimal:2',
        'potongan_kasbon' => 'decimal:2',
        'nominal_bersih' => 'decimal:2',
    ];

    public function penggajian()
    {
        return $this->belongsTo(Penggajian::class, 'id_penggajian');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }
}
