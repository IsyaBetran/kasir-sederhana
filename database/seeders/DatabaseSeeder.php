<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Produk::insert([
            ['nama_produk' => 'Beras 5kg', 'harga_produk' => 74000, 'stok_produk' => 20],
            ['nama_produk' => 'Gula 1kg', 'harga_produk' => 25000, 'stok_produk' => 40],
            ['nama_produk' => 'Minyak goreng 1L', 'harga_produk' => 24000, 'stok_produk' => 30],
            ['nama_produk' => 'Telur Ayam 1kg', 'harga_produk' => 24000, 'stok_produk' => 50],
            ['nama_produk' => 'Kopi bubuk 250gr', 'harga_produk' => 12000, 'stok_produk' => 60]
        ]);
    }
}
