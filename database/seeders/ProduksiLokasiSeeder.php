<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProduksiLokasi;

class ProduksiLokasiSeeder extends Seeder
{
    public function run(): void
    {
        $produksiLokasis = [
            // Gudang Pusat Jakarta (ID: 1)
            ['produk_id' => 1, 'lokasi_id' => 1, 'stok' => 25],  // Laptop
            ['produk_id' => 2, 'lokasi_id' => 1, 'stok' => 50],  // Mouse
            ['produk_id' => 3, 'lokasi_id' => 1, 'stok' => 40],  // Keyboard
            ['produk_id' => 4, 'lokasi_id' => 1, 'stok' => 15],  // Meja
            ['produk_id' => 5, 'lokasi_id' => 1, 'stok' => 20],  // Kursi
            ['produk_id' => 6, 'lokasi_id' => 1, 'stok' => 100], // Pulpen
            ['produk_id' => 7, 'lokasi_id' => 1, 'stok' => 150], // Kertas
            ['produk_id' => 8, 'lokasi_id' => 1, 'stok' => 30],  // Monitor

            // Gudang Cabang Surabaya (ID: 2)
            ['produk_id' => 1, 'lokasi_id' => 2, 'stok' => 15],  // Laptop
            ['produk_id' => 2, 'lokasi_id' => 2, 'stok' => 35],  // Mouse
            ['produk_id' => 3, 'lokasi_id' => 2, 'stok' => 25],  // Keyboard
            ['produk_id' => 6, 'lokasi_id' => 2, 'stok' => 80],  // Pulpen
            ['produk_id' => 7, 'lokasi_id' => 2, 'stok' => 120], // Kertas
            ['produk_id' => 8, 'lokasi_id' => 2, 'stok' => 20],  // Monitor

            // Toko Jakarta Pusat (ID: 3)
            ['produk_id' => 1, 'lokasi_id' => 3, 'stok' => 8],   // Laptop
            ['produk_id' => 2, 'lokasi_id' => 3, 'stok' => 20],  // Mouse
            ['produk_id' => 3, 'lokasi_id' => 3, 'stok' => 15],  // Keyboard
            ['produk_id' => 4, 'lokasi_id' => 3, 'stok' => 5],   // Meja
            ['produk_id' => 5, 'lokasi_id' => 3, 'stok' => 10],  // Kursi
            ['produk_id' => 8, 'lokasi_id' => 3, 'stok' => 12],  // Monitor

            // Toko Bandung (ID: 4)
            ['produk_id' => 1, 'lokasi_id' => 4, 'stok' => 6],   // Laptop
            ['produk_id' => 2, 'lokasi_id' => 4, 'stok' => 18],  // Mouse
            ['produk_id' => 3, 'lokasi_id' => 4, 'stok' => 12],  // Keyboard
            ['produk_id' => 6, 'lokasi_id' => 4, 'stok' => 40],  // Pulpen
            ['produk_id' => 7, 'lokasi_id' => 4, 'stok' => 60],  // Kertas

            // Gudang Surabaya Timur (ID: 5)
            ['produk_id' => 2, 'lokasi_id' => 5, 'stok' => 45],  // Mouse
            ['produk_id' => 3, 'lokasi_id' => 5, 'stok' => 30],  // Keyboard
            ['produk_id' => 4, 'lokasi_id' => 5, 'stok' => 10],  // Meja
            ['produk_id' => 5, 'lokasi_id' => 5, 'stok' => 15],  // Kursi
            ['produk_id' => 6, 'lokasi_id' => 5, 'stok' => 90],  // Pulpen
            ['produk_id' => 7, 'lokasi_id' => 5, 'stok' => 100], // Kertas
        ];

        foreach ($produksiLokasis as $produksiLokasi) {
            ProduksiLokasi::create($produksiLokasi);
        }
    }
}