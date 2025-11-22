<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Alat Bantu Jalan',
            'Alat Diagnosa',
            'P3K & Perawatan Luka',
            'Alat Bantu Pernapasan',
            'Perlengkapan Homecare'
        ];

        foreach ($categories as $catName) {
            Category::create([
                'name' => $catName,
                'slug' => Str::slug($catName),
            ]);
        }
    }
}