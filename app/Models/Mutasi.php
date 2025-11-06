<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_mutasi',
        'tanggal',
        'jenis_mutasi',
        'produksi_lokasi_id',
        'user_id',
        'jumlah',
        'keterangan',
        'referensi',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer',
    ];

    // Belongs To ProdukLokasi
    public function produksiLokasi()
    {
        return $this->belongsTo(ProduksiLokasi::class, 'produksi_lokasi_id');
    }

    // Belongs To User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Accessor untuk mendapatkan Produk
    public function produk()
    {
        return $this->produkLokasi->produk ?? null;
    }

    // Accessor untuk mendapatkan Lokasi
    public function lokasi()
    {
        return $this->produkLokasi->lokasi ?? null;
    }
}