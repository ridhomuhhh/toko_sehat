<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store; // <-- Import
use App\Models\User;  // <-- Import

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        // Cari user 'vendor' yang kita buat di UserSeeder
        $vendorUser = User::where('email', 'vendor@gmail.com')->first();

        // Buat toko untuk vendor tersebut
        if ($vendorUser) {
            Store::create([
                'user_id' => $vendorUser->id,
                'store_name' => 'Toko Sehat Vendor',
                'status' => 'approved', // Langsung setujui untuk tes
            ]);
        }
    }
}