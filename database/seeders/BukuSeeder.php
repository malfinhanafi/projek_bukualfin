<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('bukus')->insert([
            'gambar'=>'pasep.jpg',
            'id_jenis'=> '1',
            'judul_buku'=> 'Dan Bandung',
            'pengarang'=> 'Alfin',
            'penerbit'=> 'Hanafi',
            'harga'=> '120000',
            'stok'=> '12',
        ]);
    }
}
