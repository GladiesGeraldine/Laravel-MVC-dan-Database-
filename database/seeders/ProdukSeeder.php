<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk; // Tambahkan ini

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::create([
            'nama' => 'Laptop Asus',
            'harga' => 15000000
        ]);

        Produk::create([
            'nama' => 'Mouse Gaming',
            'harga' => 500000
        ]);
    }
}