<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'kategori',
        'satuan',
        'deskripsi',
        'harga',
        'stok_minimum',
        'is_active',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Many to Many dengan Lokasi through ProdukLokasi
    public function lokasis()
    {
        return $this->belongsToMany(Lokasi::class, 'produk_lokasis')
                    ->withPivot('stok')
                    ->withTimestamps();
    }

    // Has Many ke ProduksiLokasi
    public function produksiLokasis()
    {
        return $this->hasMany(ProduksiLokasi::class, 'produk_id');
    }

    // Mutasi melalui ProduksiLokasi
    public function mutasis()
    {
        return $this->hasManyThrough(Mutasi::class, ProduksiLokasi::class, 'produk_id', 'produksi_lokasi_id');
    }
}