<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    protected $fillable = [
        'tanggal', 'kategori', 'jenis_penjualan', 'nama_pelanggan', 'kuantitas_kg',
        'daerah_tujuan', 'sumber_dana', 'nominal', 'status', 'catatan_penolakan', 'id_user',
        'keterangan', 'id_karyawan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }

    public function verifikasi(): void
    {
        $this->update([
            'status' => 'terverifikasi',
            'catatan_penolakan' => null,
        ]);
    }

    public function tolak(string $catatan): void
    {
        $this->update([
            'status' => 'perlu_diperbaiki',
            'catatan_penolakan' => $catatan,
        ]);
    }
}
