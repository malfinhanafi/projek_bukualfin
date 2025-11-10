<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jenis extends Model
{
    protected $fillable = [
        'nama_jenis',
    ];
     public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'id_jenis');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_buku');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_buku');
    }
}
