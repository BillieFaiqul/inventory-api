<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProduksiLokasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'produk_id',
        'lokasi_id',
        'stok',
    ];

    protected $casts = [
        'stok' => 'integer',
    ];

    // Belongs To Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    // Belongs To Lokasi
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    // Has Many Mutasi
    public function mutasis()
    {
        return $this->hasMany(Mutasi::class, 'produksi_lokasi_id');
    }
}