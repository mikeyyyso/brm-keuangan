<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $fillable = ['id_user', 'judul', 'pesan', 'link', 'is_read', 'related_id', 'related_type'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Mengirim notifikasi internal ke user tertentu.
     */
    public static function kirim(int $idUser, string $judul, string $pesan, ?string $link = null, ?int $relatedId = null, ?string $relatedType = null): self
    {
        return static::create([
            'id_user' => $idUser,
            'judul' => $judul,
            'pesan' => $pesan,
            'link' => $link,
            'related_id' => $relatedId,
            'related_type' => $relatedType,
            'is_read' => false,
        ]);
    }
}
