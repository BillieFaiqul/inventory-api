<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mutasi;
use Carbon\Carbon;

class MutasiSeeder extends Seeder
{
    public function run(): void
    {
        $mutasis = [
            // Mutasi Masuk - Pembelian ke Gudang Pusat
            [
                'nomor_mutasi' => 'MUT-20251101-001',
                'tanggal' => Carbon::parse('2025-11-01'),
                'jenis_mutasi' => 'masuk',
                'produksi_lokasi_id' => 1, // Laptop di Gudang Pusat
                'user_id' => 1,
                'jumlah' => 10,
                'keterangan' => 'Pembelian dari supplier ABC',
                'referensi' => 'PO-2025-001',
            ],
            [
                'nomor_mutasi' => 'MUT-20251101-002',
                'tanggal' => Carbon::parse('2025-11-01'),
                'jenis_mutasi' => 'masuk',
                'produksi_lokasi_id' => 2, // Mouse di Gudang Pusat
                'user_id' => 1,
                'jumlah' => 50,
                'keterangan' => 'Pembelian dari supplier XYZ',
                'referensi' => 'PO-2025-002',
            ],

            // Mutasi Keluar - Penjualan dari Toko Jakarta
            [
                'nomor_mutasi' => 'MUT-20251102-001',
                'tanggal' => Carbon::parse('2025-11-02'),
                'jenis_mutasi' => 'keluar',
                'produksi_lokasi_id' => 15, // Laptop di Toko Jakarta
                'user_id' => 3,
                'jumlah' => 2,
                'keterangan' => 'Penjualan ke customer',
                'referensi' => 'SO-2025-001',
            ],
            [
                'nomor_mutasi' => 'MUT-20251102-002',
                'tanggal' => Carbon::parse('2025-11-02'),
                'jenis_mutasi' => 'keluar',
                'produksi_lokasi_id' => 16, // Mouse di Toko Jakarta
                'user_id' => 3,
                'jumlah' => 5,
                'keterangan' => 'Penjualan ke customer',
                'referensi' => 'SO-2025-002',
            ],

            // Mutasi Masuk - Retur dari customer
            [
                'nomor_mutasi' => 'MUT-20251103-001',
                'tanggal' => Carbon::parse('2025-11-03'),
                'jenis_mutasi' => 'masuk',
                'produksi_lokasi_id' => 16, // Mouse di Toko Jakarta
                'user_id' => 3,
                'jumlah' => 1,
                'keterangan' => 'Retur dari customer - produk cacat',
                'referensi' => 'RTR-2025-001',
            ],

            // Mutasi Keluar - Kirim ke cabang
            [
                'nomor_mutasi' => 'MUT-20251103-002',
                'tanggal' => Carbon::parse('2025-11-03'),
                'jenis_mutasi' => 'keluar',
                'produksi_lokasi_id' => 1, // Laptop dari Gudang Pusat
                'user_id' => 2,
                'jumlah' => 5,
                'keterangan' => 'Kirim ke Gudang Surabaya',
                'referensi' => 'TRF-2025-001',
            ],

            // Mutasi Masuk - Terima dari pusat
            [
                'nomor_mutasi' => 'MUT-20251103-003',
                'tanggal' => Carbon::parse('2025-11-03'),
                'jenis_mutasi' => 'masuk',
                'produksi_lokasi_id' => 9, // Laptop di Gudang Surabaya
                'user_id' => 2,
                'jumlah' => 5,
                'keterangan' => 'Terima dari Gudang Pusat',
                'referensi' => 'TRF-2025-001',
            ],

            // Mutasi Masuk - Restok ATK
            [
                'nomor_mutasi' => 'MUT-20251104-001',
                'tanggal' => Carbon::parse('2025-11-04'),
                'jenis_mutasi' => 'masuk',
                'produksi_lokasi_id' => 6, // Pulpen di Gudang Pusat
                'user_id' => 4,
                'jumlah' => 100,
                'keterangan' => 'Pembelian ATK bulanan',
                'referensi' => 'PO-2025-003',
            ],
            [
                'nomor_mutasi' => 'MUT-20251104-002',
                'tanggal' => Carbon::parse('2025-11-04'),
                'jenis_mutasi' => 'masuk',
                'produksi_lokasi_id' => 7, // Kertas di Gudang Pusat
                'user_id' => 4,
                'jumlah' => 150,
                'keterangan' => 'Pembelian ATK bulanan',
                'referensi' => 'PO-2025-003',
            ],

            // Mutasi Keluar - Penjualan Toko Bandung
            [
                'nomor_mutasi' => 'MUT-20251105-001',
                'tanggal' => Carbon::parse('2025-11-05'),
                'jenis_mutasi' => 'keluar',
                'produksi_lokasi_id' => 21, // Laptop di Toko Bandung
                'user_id' => 3,
                'jumlah' => 1,
                'keterangan' => 'Penjualan ke customer',
                'referensi' => 'SO-2025-003',
            ],

            // Mutasi Keluar - Pemakaian internal
            [
                'nomor_mutasi' => 'MUT-20251105-002',
                'tanggal' => Carbon::parse('2025-11-05'),
                'jenis_mutasi' => 'keluar',
                'produksi_lokasi_id' => 24, // Pulpen di Toko Bandung
                'user_id' => 4,
                'jumlah' => 5,
                'keterangan' => 'Pemakaian internal kantor',
                'referensi' => 'INT-2025-001',
            ],
        ];

        foreach ($mutasis as $mutasi) {
            Mutasi::create($mutasi);
        }
    }
}