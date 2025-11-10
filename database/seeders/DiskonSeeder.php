<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DiskonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           DB::table('diskons')->insert([
            'nama_diskon'=>'HAPPY YIPPIE',
            'persentase'=> '20',
            'tanggal_awal'=> '25-05-2025',
           'tanggal_akhir'=> '26-06-2026',
        ]);
    }
}
