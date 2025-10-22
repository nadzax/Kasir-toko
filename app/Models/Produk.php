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
        'harga',
        'harga_beli',
        'stok',
        'kategori_id',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'harga_beli' => 'decimal:2',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class,  'kategori_id');
    }

    // Method untuk menghitung keuntungan
    public function getKeuntunganAttribute()
    {
        return $this->harga - $this->harga_beli;
    }

    // Method untuk menghitung persentase keuntungan
    public function getPersenKeuntunganAttribute()
    {
        if ($this->harga_beli <= 0) {
            return 0;
        }
        
        return ($this->keuntungan / $this->harga_beli) * 100;
    }

    // Method untuk mengecek apakah produk menguntungkan
    public function isMenguntungkan()
    {
        return $this->keuntungan > 0;
    }

    // Method untuk format harga
    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function getFormattedHargaBeliAttribute()
    {
        return 'Rp ' . number_format($this->harga_beli, 0, ',', '.');
    }

    public function getFormattedKeuntunganAttribute()
    {
        return 'Rp ' . number_format($this->keuntungan, 0, ',', '.');
    }
}