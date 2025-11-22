<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Store;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil toko pertama (milik vendor)
        $store = Store::first();

        if (!$store) {
            $this->command->info('Toko tidak ditemukan. Pastikan StoreSeeder dijalankan dulu.');
            return;
        }

        // Data Katalog: 5 Kategori x 5 Produk
        $catalog = [
            'Alat Bantu Jalan' => [
                ['name' => 'Kursi Roda Standard', 'price' => 1250000, 'desc' => 'Kursi roda besi chrome yang kuat dan nyaman, bisa dilipat.'],
                ['name' => 'Tongkat Kaki Tiga', 'price' => 120000, 'desc' => 'Tongkat bantu jalan dengan 3 kaki untuk kestabilan ekstra bagi lansia.'],
                ['name' => 'Walker Aluminium', 'price' => 350000, 'desc' => 'Alat bantu jalan model jemuran (walker) bahan ringan, bisa diatur ketinggiannya.'],
                ['name' => 'Kruk Ketiak (Sepasang)', 'price' => 180000, 'desc' => 'Tongkat ketiak bahan aluminium, ketinggian bisa diatur (adjustable).'],
                ['name' => 'Kursi Roda Travel', 'price' => 1800000, 'desc' => 'Kursi roda ringan khusus untuk bepergian, mudah masuk bagasi mobil.'],
            ],
            'Alat Diagnosa' => [
                ['name' => 'Tensimeter Digital', 'price' => 250000, 'desc' => 'Alat pengukur tekanan darah otomatis, akurat dan mudah digunakan.'],
                ['name' => 'Termometer Infrared', 'price' => 150000, 'desc' => 'Termometer tembak non-kontak, hasil cepat dalam 1 detik.'],
                ['name' => 'Oximeter Pulse', 'price' => 75000, 'desc' => 'Alat ukur kadar oksigen dalam darah (SpO2) dan detak jantung.'],
                ['name' => 'Stetoskop Dual Head', 'price' => 120000, 'desc' => 'Stetoskop standar medis dengan sensitivitas suara yang baik.'],
                ['name' => 'Alat Cek Gula Darah Kit', 'price' => 300000, 'desc' => 'Paket lengkap alat cek gula darah, asam urat, dan kolesterol (3in1).'],
            ],
            'P3K & Perawatan Luka' => [
                ['name' => 'Kasa Steril (Box)', 'price' => 35000, 'desc' => 'Kasa steril untuk menutup luka agar terhindar dari infeksi.'],
                ['name' => 'Perban Elastis', 'price' => 15000, 'desc' => 'Perban pembalut untuk keseleo atau cedera otot.'],
                ['name' => 'Plester Luka Anti Air', 'price' => 10000, 'desc' => 'Plester luka transparan dan tahan air, isi 10 pcs.'],
                ['name' => 'Cairan Antiseptik 60ml', 'price' => 12000, 'desc' => 'Cairan pembersih luka untuk membunuh kuman dan mencegah infeksi.'],
                ['name' => 'Gunting Medis', 'price' => 45000, 'desc' => 'Gunting stainless steel tahan karat untuk keperluan medis dan perban.'],
            ],
            'Alat Bantu Pernapasan' => [
                ['name' => 'Nebulizer Kompresor', 'price' => 450000, 'desc' => 'Alat uap untuk terapi asma dan gangguan pernapasan.'],
                ['name' => 'Tabung Oksigen Portable', 'price' => 65000, 'desc' => 'Oksigen murni dalam kaleng praktis, siap pakai untuk sesak napas mendadak.'],
                ['name' => 'Masker Oksigen Dewasa', 'price' => 25000, 'desc' => 'Masker transparan dengan selang untuk tabung oksigen medis.'],
                ['name' => 'Suction Pump Portable', 'price' => 1100000, 'desc' => 'Alat penyedot dahak portabel, cocok untuk perawatan di rumah.'],
                ['name' => 'Inhaler Uap Manual', 'price' => 85000, 'desc' => 'Alat terapi uap sederhana untuk melegakan hidung tersumbat.'],
            ],
            'Perlengkapan Homecare' => [
                ['name' => 'Kasur Decubitus', 'price' => 600000, 'desc' => 'Kasur angin anti-luka baring untuk pasien yang lama berbaring.'],
                ['name' => 'Kursi Mandi Pasien', 'price' => 450000, 'desc' => 'Bangku mandi anti-slip untuk lansia atau pasien pasca operasi.'],
                ['name' => 'Pispot Urinal Pria', 'price' => 35000, 'desc' => 'Wadah urin bahan plastik tebal, mudah dibersihkan.'],
                ['name' => 'Commode Chair (Kursi BAB)', 'price' => 750000, 'desc' => 'Kursi toilet portable dengan roda, memudahkan pasien buang air.'],
                ['name' => 'Tiang Infus Portable', 'price' => 180000, 'desc' => 'Tiang infus stainless dengan roda yang bisa diatur ketinggiannya.'],
            ],
        ];

        // Proses Looping
        foreach ($catalog as $categoryName => $products) {
            // 1. Cari ID Kategori berdasarkan nama (slug)
            $category = Category::where('slug', Str::slug($categoryName))->first();

            if ($category) {
                foreach ($products as $item) {
                    // 2. Buat Produk
                    Product::create([
                        'store_id' => $store->id,
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'description' => $item['desc'],
                        'price' => $item['price'],
                        'stock' => rand(10, 50), // Stok acak antara 10-50
                        'image' => null, // Gambar kosong dulu
                    ]);
                }
            }
        }
    }
}