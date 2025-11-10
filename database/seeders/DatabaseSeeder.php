<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // Tambahkan baris ini

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Membuat user dengan password terenkripsi
        User::create([
            'name' => 'Kasir1',
            'email' => 'kasir1@gmail.com',
            'password' => Hash::make('kasir1'),
        ]);
    }
}
