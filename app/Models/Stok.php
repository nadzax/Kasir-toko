<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'produk_id',
        'nama_suplier',
        'jumlah',
        'tanggal',
        'tanggal_expired'
    ];

    protected $dates = [
        'tanggal',
        'tanggal_expired'
    ];

    // Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Scope untuk stok yang belum expired
    public function scopeNotExpired($query)
    {
        return $query->where(function($q) {
            $q->whereNull('tanggal_expired')
              ->orWhere('tanggal_expired', '>', now()->toDateString());
        });
    }

    // Scope untuk stok yang sudah expired
    public function scopeExpired($query)
    {
        return $query->where('tanggal_expired', '<=', now()->toDateString())
                    ->whereNotNull('tanggal_expired');
    }

    // Check apakah stok ini expired
    public function isExpired()
    {
        if (!$this->tanggal_expired) {
            return false;
        }
        
        return $this->tanggal_expired <= now()->toDateString();
    }
}