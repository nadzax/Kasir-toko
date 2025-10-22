<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expired extends Model
{
    use HasFactory;

    public $timestime = false;

    public $fillable = [
        'produk_id',
        'jumlah',
        'tanggal',
        'nama_suplier',
    ];

    public $timestamps = false;

    public function produk() {
        return $this->belongsTo(Produk::class);
    }
}
