<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KasirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         User::factory(10)->create();
         DB::table('kasirs')->insert([
            'name' => 'alfin',
            'email' => 'kasir@gmail.com',
            'password' => bcrypt('kasir1')
        ]);
    }
}
