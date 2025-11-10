<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PembeliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('pembelis')->insert([
            'nama_pembeli' => 'alfin',
            'no_telp' => '089538523',
            'alamat' => 'Bandung'
        ]);
    }
}
