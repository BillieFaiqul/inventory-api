<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_lokasi',
        'nama_lokasi',
        'alamat',
        'penanggung_jawab',
        'telepon',
        'tipe_lokasi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Many to Many dengan Produk through ProdukLokasi
    public function produks()
    {
        return $this->belongsToMany(Produk::class, 'produk_lokasis')
                    ->withPivot('stok')
                    ->withTimestamps();
    }

    // Has Many ke ProduksiLokasi
    public function produksiLokasis()
    {
        return $this->hasMany(ProduksiLokasi::class);
    }
}