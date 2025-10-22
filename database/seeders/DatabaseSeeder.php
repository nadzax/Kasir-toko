<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        \App\Models\User::create([
            'nama' => 'Petugas',
            'username' => 'petugas',
            'role' => 'petugas',
            'password' => bcrypt('password'),
        ]);

        \App\Models\User::create([
            'nama' => 'Aldhi Ekananda A R,S.Kom',
            'username' => 'admin1',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        \App\Models\User::create([
            'nama' => 'Patah Yasin S.Kom',
            'username' => 'admin2',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        \App\Models\User::create([
            'nama' => 'Megi Priyanto',
            'username' => 'admin3',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        \App\Models\User::create([
            'nama' => 'Ahmad Zaidan',
            'username' => 'petugas1',
            'role' => 'petugas',
            'password' => bcrypt('password'),
        ]);

        \App\Models\User::create([
            'nama' => 'Defan Dwi Meliansyah',
            'username' => 'petugas2',
            'role' => 'petugas',
            'password' => bcrypt('password'),
        ]);


        \App\Models\Pelanggan::create([
            'nama' => 'Dodo Sidodo',
            'alamat' => 'Padaherang',
            'nomor_tlp' => '082288877766'
        ]);

        \App\Models\Pelanggan::create([
            'nama' => 'Hanifah',
            'alamat' => 'Kalipucang',
            'nomor_tlp' => '082288866677'
        ]);

        \App\Models\Pelanggan::create([
            'nama' => 'Ahmad Fahri Fauzan',
            'alamat' => 'Paledah',
            'nomor_tlp' => '081389172931'
        ]);

        \App\Models\Pelanggan::create([
            'nama' => 'Akbar Dwi Pebriansyah',
            'alamat' => 'Mangunjaya',
            'nomor_tlp' => '081212845581'
        ]);

        \App\Models\Pelanggan::create([
            'nama' => 'Septri Apriliani',
            'alamat' => 'Sopla',
            'nomor_tlp' => '082118254547'
        ]);

        \App\Models\Pelanggan::create([
            'nama' => 'Diska Tria Kinanti',
            'alamat' => 'Tunggilis',
            'nomor_tlp' => '081223287973'
        ]);

        \App\Models\Pelanggan::create([
            'nama' => 'Zahra Aufa Nada',
            'alamat' => 'Tunggilis',
            'nomor_tlp' => '0882001562267'
        ]);

        \App\Models\Kategori::create([
            'nama_kategori' => 'Makanan',
        ]);

        \App\Models\Kategori::create([
            'nama_kategori' => 'Minuman',
        ]);

        \App\Models\Kategori::create([
            'nama_kategori' => 'Elektronik',
        ]);

        \App\Models\Kategori::create([
            'nama_kategori' => 'Kecantikan',
        ]);

        \App\Models\Kategori::create([
            'nama_kategori' => 'Kesehatan',
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 1,
            'kode_produk' => '1001',
            'nama_produk' => 'Chiki Taro',
            'harga_beli' => 4000,
            'harga' => 5000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 2,
            'kode_produk' => '1002',
            'nama_produk' => 'Le Mineral',
            'harga_beli' => 2500,
            'harga' => 3500
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 3,
            'kode_produk' => '1003',
            'nama_produk' => 'Smartphone Samsung Galaxy S24 Ultra 12/512GB',
            'harga_beli' => 18500000,
            'harga' => 19500000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 3,
            'kode_produk' => '1004',
            'nama_produk' => 'Laptop Asus ROG Strix G16 i9-13980HX RTX 4070',
            'harga_beli' => 35000000,
            'harga' => 36500000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 3,
            'kode_produk' => '1005',
            'nama_produk' => 'Smart TV LG OLED 55 inci 4K UHD AI ThinQ',
            'harga_beli' => 16000000,
            'harga' => 16999000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 3,
            'kode_produk' => '1006',
            'nama_produk' => 'Kamera Mirrorless Sony Alpha 7 IV 33MP + Lensa 28-70mm',
            'harga_beli' => 37000000,
            'harga' => 38500000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 3,
            'kode_produk' => '1007',
            'nama_produk' => 'Headphone Sony WH-1000XM5 Noise Cancelling Wireless',
            'harga_beli' => 5500000,
            'harga' => 6199000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 4,
            'kode_produk' => '1008',
            'nama_produk' => 'Tensimeter Digital Omron HEM-7156T',
            'harga_beli' => 950000,
            'harga' => 1050000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 4,
            'kode_produk' => '1009',
            'nama_produk' => 'Masker Medis 3 Ply Sensi Original Earloop Isi 50',
            'harga_beli' => 30000,
            'harga' => 45000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 4,
            'kode_produk' => '1010',
            'nama_produk' => 'Suplemen Vitamin C Blackmores Bio C 1000mg (90 Tablet)',
            'harga_beli' => 320000,
            'harga' => 399000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 4,
            'kode_produk' => '1011',
            'nama_produk' => 'Oximeter Jari Beurer PO30',
            'harga_beli' => 400000,
            'harga' => 499000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 4,
            'kode_produk' => '1012',
            'nama_produk' => 'Termometer Digital Omron MC-246',
            'harga_beli' => 70000,
            'harga' => 95000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 5,
            'kode_produk' => '1013',
            'nama_produk' => 'Lip Cream Implora Urban Lip Cream Matte Shade 05',
            'harga_beli' => 25000,
            'harga' => 39000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 5,
            'kode_produk' => '1014',
            'nama_produk' => 'Masker Garnier Serum Mask Hydra Bomb Green Tea',
            'harga_beli' => 15000,
            'harga' => 25000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 5,
            'kode_produk' => '1015',
            'nama_produk' => 'Sunscreen Azarine Hydrasoothe Sunscreen Gel SPF45 PA++++ 30ml',
            'harga_beli' => 55000,
            'harga' => 75000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 5,
            'kode_produk' => '1016',
            'nama_produk' => 'Cushion Wardah Colorfit Velvet Matte SPF30 PA+++',
            'harga_beli' => 110000,
            'harga' => 135000
        ]);

        \App\Models\Produk::create([
            'kategori_id' => 5,
            'kode_produk' => '1017',
            'nama_produk' => 'Serum Somethinc Niacinamide 10% + Moisture Sabi Beet 20ml',
            'harga_beli' => 75000,
            'harga' => 95000
        ]);

        \App\Models\Stok::create([
            'produk_id' => 1,
            'nama_suplier' => 'Toko Haji Usman',
            'jumlah' => 250,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 2,
            'nama_suplier' => 'Agen Le Mineral',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 3,
            'nama_suplier' => 'Samsung Official Distributor Indonesia',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 4,
            'nama_suplier' => 'PT Asus Indonesia',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 5,
            'nama_suplier' => 'LG Electronics Indonesia',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 6,
            'nama_suplier' => 'Sony Indonesia',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 7,
            'nama_suplier' => 'PT Sony Audio Distributor',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 8,
            'nama_suplier' => 'Omron Healthcare Indonesia',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 9,
            'nama_suplier' => 'PT Beurer Medical Indonesia',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 10,
            'nama_suplier' => 'Omron Healthcare Indonesia',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 11,
            'nama_suplier' => 'Kalbe Blackmores Nutrition',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 12,
            'nama_suplier' => 'PT Arista Latindo (Sensi Mask Official)',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 13,
            'nama_suplier' => 'PT Avo Innovation Technology (Somethinc Official)',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 14,
            'nama_suplier' => 'PT Paragon Technology and Innovation (Wardah)',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 15,
            'nama_suplier' => 'PT Implora Sukses Abadi',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 16,
            'nama_suplier' => 'PT L Oreal Indonesia (Garnier)',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Stok::create([
            'produk_id' => 17,
            'nama_suplier' => 'PT Priskila Prima Makmur (Azarine)',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\Produk::where('id', 1)->update([
            'stok' => 250,
        ]);

        \App\Models\Produk::where('id', 2)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 3)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 4)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 5)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 6)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 7)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 8)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 9)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 10)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 11)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 12)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 13)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 14)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 15)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 16)->update([
            'stok' => 100,
        ]);

        \App\Models\Produk::where('id', 17)->update([
            'stok' => 100,
        ]);

        \App\Models\Penjualan::create([
            'user_id' => 1,
            'pelanggan_id' => 1,
            'nomor_transaksi' => date('Ymd') . '0001',
            'tanggal' => date('Y-m-d H:i:s',  strtotime('-1 day')),
            'subtotal' => 8500,
            'pajak' => 850,
            'total' => 9350,
            'tunai' => 10000,
            'kembalian' => 650

        ]);

        \App\Models\Penjualan::create([
            'user_id' => 2,
            'pelanggan_id' => 2,
            'nomor_transaksi' => date('Ymd') . '0002',
            'tanggal' => date('Y-m-d H:i:s', strtotime('-1 day')),
            'subtotal' => 13500,
            'pajak' => 1350,
            'total' => 14850,
            'tunai' => 20000,
            'kembalian' => 5150

        ]);

        \App\Models\DetilPenjualan::create([
            'penjualan_id' => 1,
            'produk_id' => 1,
            'jumlah' => 1,
            'harga_produk' => 5000,
            'subtotal' => 5000,
        ]);

        \App\Models\DetilPenjualan::create([
            'penjualan_id' => 1,
            'produk_id' => 2,
            'jumlah' => 1,
            'harga_produk' => 3500,
            'subtotal' => 3500,
        ]);

        \App\Models\DetilPenjualan::create([
            'penjualan_id' => 2,
            'produk_id' => 1,
            'jumlah' => 2,
            'harga_produk' => 5000,
            'subtotal' => 10000,
        ]);

        \App\Models\DetilPenjualan::create([
            'penjualan_id' => 2,
            'produk_id' => 2,
            'jumlah' => 1,
            'harga_produk' => 3500,
            'subtotal' => 3500,
        ]);

        // Panggil seeder diskon di sini
        $this->call(DiskonSeeder::class);
    }
}
