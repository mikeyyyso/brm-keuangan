<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['nama', 'username', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    public function isBagianKeuangan(): bool
    {
        return $this->role === 'bagian_keuangan';
    }

    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class, 'id_user');
    }
}
