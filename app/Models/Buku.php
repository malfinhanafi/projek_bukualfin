<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{   
     protected $table = 'bukus'; 
     protected $fillable = [
        'gambar',
        'id_jenis',
        'judul_buku',
        'pengarang',
        'penerbit',
        'harga',
        'stok',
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
