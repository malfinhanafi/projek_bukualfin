<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembeli extends Model
{
    protected $fillable = [
        'nama_pembeli',
        'no_telp',
        'alamat',
    ];

     public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_pembeli');
    }
}
