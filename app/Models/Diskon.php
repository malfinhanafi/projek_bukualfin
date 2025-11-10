<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diskon extends Model
{   
    protected $table = 'diskons'; 
    protected $fillable = [
        'nama_diskon',
        'persentase',
        'tanggal_awal',
        'tanggal_akhir',
    ];
     public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_diskon');
    }
}
