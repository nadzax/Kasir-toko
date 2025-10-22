<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetilPenjualan extends Model
{
    use HasFactory;

    public $timestamps = false;

   protected $fillable = [
        'penjualan_id',
        'produk_id',
        'nama_produk',
        'harga_produk',
        'jumlah',
        'subtotal'
    ];

    // Supaya otomatis ikut ketika model diambil
    protected $appends = ['nama_produk', 'harga_asli'];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Accessor untuk nama_produk
    public function getNamaProdukAttribute()
    {
        return $this->produk?->nama_produk ?? 'Produk tidak ditemukan';
    }

    // Accessor untuk harga_asli
    public function getHargaAsliAttribute()
    {
        return $this->produk?->harga ?? 0;
    }
}
