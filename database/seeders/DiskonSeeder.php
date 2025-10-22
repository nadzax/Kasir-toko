<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Diskon;
use App\Models\Produk;

class DiskonSeeder extends Seeder
{
    public function run()
    {
        // Contoh diskon minimal belanja
        Diskon::create([
            'nama' => 'Diskon Belanja 100K',
            'jenis' => 'persen',
            'nilai' => 10,
            'tipe' => 'minimal_belanja',
            'minimal_belanja' => 100000,
            'aktif' => true,
            'deskripsi' => 'Diskon 10% untuk pembelian minimal Rp 100.000'
        ]);

        Diskon::create([
            'nama' => 'Diskon Belanja 500K',
            'jenis' => 'nominal',
            'nilai' => 75000,
            'tipe' => 'minimal_belanja',
            'minimal_belanja' => 500000,
            'aktif' => true,
            'deskripsi' => 'Diskon Rp 75.000 untuk pembelian minimal Rp 500.000'
        ]);

        // Contoh diskon produk khusus (sesuaikan dengan produk yang ada)
        $produk = Produk::first();
        if ($produk) {
            Diskon::create([
                'nama' => 'Diskon Produk ' . $produk->nama_produk,
                'jenis' => 'persen',
                'nilai' => 15,
                'tipe' => 'produk',
                'produk_id' => $produk->id,
                'aktif' => true,
                'deskripsi' => 'Diskon khusus 15% untuk ' . $produk->nama_produk
            ]);
        }
    }
}