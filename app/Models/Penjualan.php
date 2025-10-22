<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'pelanggan_id',
        'nomor_transaksi',
        'tanggal',
        'subtotal',
        'pajak',
        'total',
        'tunai',
        'kembalian',
        'status',
        'diskon_id',
        'diskon_nominal',
        'diskon_persen',
    ];

    protected $casts = [
        'diskon_nominal' => 'decimal:2',
        'diskon_persen' => 'decimal:2'
    ];

    public function diskon()
    {
        return $this->belongsTo(Diskon::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detilPenjualans()
    {
        return $this->hasMany(DetilPenjualan::class);
    }
}
