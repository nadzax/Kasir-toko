<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Diskon extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jenis',
        'nilai',
        'tipe',
        'minimal_belanja',
        'produk_id',
        'aktif',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_berakhir'
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'nilai' => 'decimal:2',
        'minimal_belanja' => 'decimal:2',
        'tanggal_mulai' => 'datetime',
        'tanggal_berakhir' => 'datetime'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }

    /**
     * Cek apakah diskon sedang berlaku (berdasarkan tanggal dan status aktif)
     */
    public function isBerlaku()
    {
        if (!$this->aktif) {
            return false;
        }

        $now = Carbon::now();

        // Jika ada tanggal mulai, cek apakah sudah dimulai
        if ($this->tanggal_mulai && $now->lt($this->tanggal_mulai)) {
            return false;
        }

        // Jika ada tanggal berakhir, cek apakah belum berakhir
        if ($this->tanggal_berakhir && $now->gt($this->tanggal_berakhir)) {
            return false;
        }

        return true;
    }

    /**
     * Get status diskon (Aktif, Nonaktif, Akan Datang, Berakhir)
     */
    public function getStatusAttribute()
    {
        if (!$this->aktif) {
            return 'nonaktif';
        }

        $now = Carbon::now();

        if ($this->tanggal_mulai && $now->lt($this->tanggal_mulai)) {
            return 'akan_datang';
        }

        if ($this->tanggal_berakhir && $now->gt($this->tanggal_berakhir)) {
            return 'berakhir';
        }

        return 'aktif';
    }

    /**
     * Get label status untuk display
     */
    public function getStatusLabelAttribute()
    {
        switch ($this->status) {
            case 'aktif':
                return 'Aktif';
            case 'nonaktif':
                return 'Nonaktif';
            case 'akan_datang':
                return 'Akan Datang';
            case 'berakhir':
                return 'Berakhir';
            default:
                return 'Unknown';
        }
    }

    /**
     * Get CSS class untuk status badge
     */
    public function getStatusBadgeClassAttribute()
    {
        switch ($this->status) {
            case 'aktif':
                return 'badge badge-success';
            case 'nonaktif':
                return 'badge badge-secondary';
            case 'akan_datang':
                return 'badge badge-info';
            case 'berakhir':
                return 'badge badge-danger';
            default:
                return 'badge badge-light';
        }
    }

    // Helper method untuk menghitung diskon (sudah ada, ditambahkan validasi berlaku)
    public function hitungDiskon($nilai_transaksi = null, $harga_produk = null)
    {
        if (!$this->isBerlaku()) {
            return 0;
        }

        if ($this->tipe === 'minimal_belanja') {
            if (!$nilai_transaksi || $nilai_transaksi < $this->minimal_belanja) {
                return 0;
            }
            
            if ($this->jenis === 'persen') {
                return ($nilai_transaksi * $this->nilai) / 100;
            } else {
                return $this->nilai;
            }
        }

        if ($this->tipe === 'produk' && $harga_produk) {
            if ($this->jenis === 'persen') {
                return ($harga_produk * $this->nilai) / 100;
            } else {
                return $this->nilai;
            }
        }

        return 0;
    }
}