<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lokasi;

class LokasiSeeder extends Seeder
{
    public function run(): void
    {
        $lokasis = [
            [
                'kode_lokasi' => 'GD-PST-01',
                'nama_lokasi' => 'Gudang Pusat Jakarta',
                'alamat' => 'Jl. Raya Bekasi KM 20, Jakarta Timur',
                'penanggung_jawab' => 'Budi Santoso',
                'telepon' => '021-8888-9999',
                'tipe_lokasi' => 'pusat',
                'is_active' => true,
            ],
            [
                'kode_lokasi' => 'GD-CBG-01',
                'nama_lokasi' => 'Gudang Cabang Surabaya',
                'alamat' => 'Jl. Ahmad Yani No. 45, Surabaya',
                'penanggung_jawab' => 'Siti Aminah',
                'telepon' => '031-7777-8888',
                'tipe_lokasi' => 'cabang',
                'is_active' => true,
            ],
            [
                'kode_lokasi' => 'TK-JKT-01',
                'nama_lokasi' => 'Toko Jakarta Pusat',
                'alamat' => 'Jl. Thamrin No. 100, Jakarta Pusat',
                'penanggung_jawab' => 'Dewi Lestari',
                'telepon' => '021-5555-6666',
                'tipe_lokasi' => 'toko',
                'is_active' => true,
            ],
            [
                'kode_lokasi' => 'TK-BDG-01',
                'nama_lokasi' => 'Toko Bandung',
                'alamat' => 'Jl. Dago No. 25, Bandung',
                'penanggung_jawab' => 'Andi Wijaya',
                'telepon' => '022-4444-5555',
                'tipe_lokasi' => 'toko',
                'is_active' => true,
            ],
            [
                'kode_lokasi' => 'GD-SBY-01',
                'nama_lokasi' => 'Gudang Surabaya Timur',
                'alamat' => 'Jl. Rungkut Industri No. 88, Surabaya',
                'penanggung_jawab' => 'Hendra Gunawan',
                'telepon' => '031-9999-0000',
                'tipe_lokasi' => 'gudang',
                'is_active' => true,
            ],
        ];

        foreach ($lokasis as $lokasi) {
            Lokasi::create($lokasi);
        }
    }
}