<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            [
                'kode_produk' => 'ELK-001',
                'nama_produk' => 'Laptop ASUS ROG',
                'kategori' => 'Elektronik',
                'satuan' => 'pcs',
                'deskripsi' => 'Laptop gaming ASUS ROG dengan spesifikasi tinggi',
                'harga' => 15000000,
                'stok_minimum' => 5,
                'is_active' => true,
            ],
            [
                'kode_produk' => 'ELK-002',
                'nama_produk' => 'Mouse Logitech G502',
                'kategori' => 'Elektronik',
                'satuan' => 'pcs',
                'deskripsi' => 'Mouse gaming dengan sensor presisi tinggi',
                'harga' => 750000,
                'stok_minimum' => 10,
                'is_active' => true,
            ],
            [
                'kode_produk' => 'ELK-003',
                'nama_produk' => 'Keyboard Mechanical RGB',
                'kategori' => 'Elektronik',
                'satuan' => 'pcs',
                'deskripsi' => 'Keyboard mechanical dengan RGB lighting',
                'harga' => 1200000,
                'stok_minimum' => 8,
                'is_active' => true,
            ],
            [
                'kode_produk' => 'FRN-001',
                'nama_produk' => 'Meja Kantor Minimalis',
                'kategori' => 'Furniture',
                'satuan' => 'unit',
                'deskripsi' => 'Meja kantor dengan desain minimalis modern',
                'harga' => 2500000,
                'stok_minimum' => 3,
                'is_active' => true,
            ],
            [
                'kode_produk' => 'FRN-002',
                'nama_produk' => 'Kursi Kantor Ergonomis',
                'kategori' => 'Furniture',
                'satuan' => 'unit',
                'deskripsi' => 'Kursi kantor dengan desain ergonomis',
                'harga' => 1800000,
                'stok_minimum' => 5,
                'is_active' => true,
            ],
            [
                'kode_produk' => 'ATK-001',
                'nama_produk' => 'Pulpen Gel 0.5mm',
                'kategori' => 'ATK',
                'satuan' => 'box',
                'deskripsi' => 'Pulpen gel warna hitam isi 12 pcs per box',
                'harga' => 48000,
                'stok_minimum' => 20,
                'is_active' => true,
            ],
            [
                'kode_produk' => 'ATK-002',
                'nama_produk' => 'Kertas A4 80gsm',
                'kategori' => 'ATK',
                'satuan' => 'rim',
                'deskripsi' => 'Kertas A4 80gsm isi 500 lembar',
                'harga' => 45000,
                'stok_minimum' => 30,
                'is_active' => true,
            ],
            [
                'kode_produk' => 'ELK-004',
                'nama_produk' => 'Monitor LED 24 inch',
                'kategori' => 'Elektronik',
                'satuan' => 'pcs',
                'deskripsi' => 'Monitor LED 24 inch Full HD',
                'harga' => 2200000,
                'stok_minimum' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
    }
}