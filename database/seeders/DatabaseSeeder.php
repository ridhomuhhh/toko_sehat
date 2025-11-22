<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            StoreSeeder::class,    // <-- Tambahkan ini (HARUS setelah User)
            ProductSeeder::class,  // <-- Tambahkan ini (HARUS setelah Store & Category)
        ]);
    }
}