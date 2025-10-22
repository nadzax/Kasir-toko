<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetilPenjualan;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.form');
    }

    public function harian(Request $request)
{
    $penjualan = Penjualan::with(['detilPenjualans.produk.kategori', 'user', 'pelanggan'])
        ->whereDate('tanggal', $request->tanggal)
        ->orderBy('id')
        ->get();

    return view('laporan.harian', [
        'penjualan' => $penjualan
    ]);
}


    public function bulanan(Request $request)
    {
        $penjualan = Penjualan::select(
            DB::raw('COUNT(id) as jumlah_transaksi'),
            DB::raw('SUM(total) as jumlah_total'),
            DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y') as tgl"),
            'status'
        )
            ->whereMonth('tanggal', $request->bulan)
            ->whereYear('tanggal', $request->tahun)
            ->groupBy('tgl', 'status')
            ->orderBy(DB::raw("STR_TO_DATE(tgl, '%d/%m/%Y')"))
            ->get();

        // Hitung total hanya untuk status 'Selesai'
        $total_selesai = $penjualan->filter(function ($row) {
            return strtolower($row->status) === 'selesai';
        })->sum('jumlah_total');

        $nama_bulan = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $bulan = $nama_bulan[$request->bulan - 1] ?? null;

        return view('laporan.bulanan', [
            'penjualan' => $penjualan,
            'bulan' => $bulan,
            'total_selesai' => $total_selesai
        ]);
    }

    public function labaRugi(Request $request)
    {
        if ($request->jenis === 'harian') {
            return $this->labaRugiHarian($request);
        } elseif ($request->jenis === 'bulanan') {
            return $this->labaRugiBulanan($request);
        } else {
            return redirect()->back()->with('error', 'Jenis laporan tidak valid');
        }
    }

    public function labaRugiHarian(Request $request)
    {
        $tanggal = $request->tanggal;

        // Ambil data penjualan yang sudah selesai pada tanggal tertentu dengan join ke detail
        $data = DB::table('penjualans')
            ->join('detil_penjualans', 'penjualans.id', '=', 'detil_penjualans.penjualan_id')
            ->join('produks', 'detil_penjualans.produk_id', '=', 'produks.id')
            ->leftJoin('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
            ->whereDate('penjualans.tanggal', $tanggal)
            ->where('penjualans.status', 'selesai')
            ->select(
                'produks.kode_produk',
                'produks.nama_produk',
                'kategoris.nama_kategori as kategori',
                'produks.harga_beli',
                DB::raw('(detil_penjualans.subtotal / NULLIF(detil_penjualans.jumlah, 0)) as harga_jual'),
                'detil_penjualans.jumlah',
                'detil_penjualans.subtotal'
            )
            ->get();

        $total_pendapatan = 0;
        $total_hpp = 0;
        $total_qty = 0;
        $detail_produk = [];
        $produk_rugi = [];
        $jumlah_transaksi = 0;

        if ($data->isNotEmpty()) {
            $jumlah_transaksi = DB::table('penjualans')
                ->whereDate('tanggal', $tanggal)
                ->where('status', 'selesai')
                ->count();
        }

        foreach ($data as $item) {
            $key = $item->kode_produk;

            if (!isset($detail_produk[$key])) {
                $detail_produk[$key] = [
                    'kode_produk' => $item->kode_produk,
                    'nama_produk' => $item->nama_produk,
                    'kategori' => $item->kategori,
                    'jumlah' => 0,
                    'harga_beli' => $item->harga_beli,
                    'harga_jual' => $item->harga_jual,
                    'total_pendapatan' => 0,
                    'total_hpp' => 0,
                    'laba' => 0
                ];
            }

            $detail_produk[$key]['jumlah'] += $item->jumlah;
            $detail_produk[$key]['total_pendapatan'] += $item->subtotal;
            $detail_produk[$key]['total_hpp'] += $item->jumlah * $item->harga_beli;
            $detail_produk[$key]['laba'] = $detail_produk[$key]['total_pendapatan'] - $detail_produk[$key]['total_hpp'];

            $total_qty += $item->jumlah;
            $total_pendapatan += $item->subtotal;
            $total_hpp += $item->jumlah * $item->harga_beli;
        }

        // Pisahkan produk yang rugi
        foreach ($detail_produk as $produk) {
            if ($produk['laba'] < 0) {
                $produk_rugi[] = $produk;
            }
        }

        // Hitung total kerugian dan jumlah produk rugi
        $total_kerugian = array_sum(array_column($produk_rugi, 'laba'));
        $jumlah_produk_rugi = count($produk_rugi);

        $laba_bersih = $total_pendapatan - $total_hpp;
        $margin_laba = $total_pendapatan > 0 ? ($laba_bersih / $total_pendapatan) * 100 : 0;

        return view('laporan.laba-rugi-harian', [
            'tanggal' => $tanggal,
            'detail_produk' => $detail_produk,
            'produk_rugi' => $produk_rugi,
            'total_qty' => $total_qty,
            'total_pendapatan' => $total_pendapatan,
            'total_hpp' => $total_hpp,
            'total_kerugian' => $total_kerugian,
            'jumlah_produk_rugi' => $jumlah_produk_rugi,
            'laba_bersih' => $laba_bersih,
            'margin_laba' => $margin_laba,
            'jumlah_transaksi' => $jumlah_transaksi
        ]);
    }

    public function labaRugiBulanan(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        // Ambil data penjualan yang sudah selesai pada bulan dan tahun tertentu
        $data = DB::table('penjualans')
            ->join('detil_penjualans', 'penjualans.id', '=', 'detil_penjualans.penjualan_id')
            ->join('produks', 'detil_penjualans.produk_id', '=', 'produks.id')
            ->leftJoin('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
            ->whereMonth('penjualans.tanggal', $bulan)
            ->whereYear('penjualans.tanggal', $tahun)
            ->where('penjualans.status', 'selesai')
            ->select(
                'penjualans.tanggal',
                'produks.kode_produk',
                'kategoris.nama_kategori as kategori',
                'produks.nama_produk',
                'produks.harga_beli',
                DB::raw('(detil_penjualans.subtotal / NULLIF(detil_penjualans.jumlah, 0)) as harga_jual'),
                'detil_penjualans.jumlah',
                'detil_penjualans.subtotal'
            )
            ->get();

        $total_pendapatan = 0;
        $total_hpp = 0;
        $detail_harian = [];
        $detail_produk = [];
        $produk_rugi = [];
        $jumlah_transaksi = 0;

        if ($data->isNotEmpty()) {
            $jumlah_transaksi = DB::table('penjualans')
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('status', 'selesai')
                ->count();
        }

        foreach ($data as $item) {
            $tgl = date('d/m/Y', strtotime($item->tanggal));
            $key_produk = $item->kode_produk;

            // Detail per hari
            if (!isset($detail_harian[$tgl])) {
                $detail_harian[$tgl] = [
                    'tanggal' => $tgl,
                    'pendapatan' => 0,
                    'hpp' => 0,
                    'laba' => 0,
                    'transaksi' => 0
                ];
            }

            // Detail per produk
            if (!isset($detail_produk[$key_produk])) {
                $detail_produk[$key_produk] = [
                    'kode_produk' => $item->kode_produk,
                    'nama_produk' => $item->nama_produk,
                    'kategori' => $item->kategori,
                    'jumlah' => 0,
                    'harga_beli' => $item->harga_beli,
                    'harga_jual' => $item->harga_jual,
                    'total_pendapatan' => 0,
                    'total_hpp' => 0,
                    'laba' => 0
                ];
            }

            $pendapatan_item = $item->subtotal;
            $hpp_item = $item->jumlah * $item->harga_beli;

            // Update detail harian
            $detail_harian[$tgl]['pendapatan'] += $pendapatan_item;
            $detail_harian[$tgl]['hpp'] += $hpp_item;
            $detail_harian[$tgl]['laba'] = $detail_harian[$tgl]['pendapatan'] - $detail_harian[$tgl]['hpp'];

            // Update detail produk
            $detail_produk[$key_produk]['jumlah'] += $item->jumlah;
            $detail_produk[$key_produk]['total_pendapatan'] += $pendapatan_item;
            $detail_produk[$key_produk]['total_hpp'] += $hpp_item;
            $detail_produk[$key_produk]['laba'] = $detail_produk[$key_produk]['total_pendapatan'] - $detail_produk[$key_produk]['total_hpp'];

            $total_pendapatan += $pendapatan_item;
            $total_hpp += $hpp_item;
        }

        // Pisahkan produk yang rugi
        foreach ($detail_produk as $produk) {
            if ($produk['laba'] < 0) {
                $produk_rugi[] = $produk;
            }
        }

        // Hitung total kerugian dan jumlah produk rugi
        $total_kerugian = array_sum(array_column($produk_rugi, 'laba'));
        $jumlah_produk_rugi = count($produk_rugi);

        // Hitung jumlah transaksi per hari
        $transaksi_harian = DB::table('penjualans')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->where('status', 'selesai')
            ->select(DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y') as tgl"), DB::raw('count(*) as jumlah'))
            ->groupBy('tgl')
            ->pluck('jumlah', 'tgl');

        // Update jumlah transaksi per hari
        foreach ($detail_harian as $tgl => &$hari) {
            $hari['transaksi'] = $transaksi_harian[$tgl] ?? 0;
        }

        // Sort detail harian berdasarkan tanggal
        uksort($detail_harian, function ($a, $b) {
            return strtotime(str_replace('/', '-', $a)) - strtotime(str_replace('/', '-', $b));
        });

        $laba_bersih = $total_pendapatan - $total_hpp;
        $margin_laba = $total_pendapatan > 0 ? ($laba_bersih / $total_pendapatan) * 100 : 0;

        $nama_bulan = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $nama_bulan_selected = $nama_bulan[$bulan - 1] ?? null;

        return view('laporan.laba-rugi-bulanan', [
            'bulan' => $nama_bulan_selected,
            'tahun' => $tahun,
            'detail_harian' => $detail_harian,
            'detail_produk' => $detail_produk,
            'produk_rugi' => $produk_rugi,
            'total_pendapatan' => $total_pendapatan,
            'total_hpp' => $total_hpp,
            'total_kerugian' => $total_kerugian,
            'jumlah_produk_rugi' => $jumlah_produk_rugi,
            'laba_bersih' => $laba_bersih,
            'margin_laba' => $margin_laba,
            'jumlah_transaksi' => $jumlah_transaksi
        ]);
    }

    // Pajak Harian
    public function pajakHarian(Request $request)
    {
        $tanggal = $request->tanggal;

        $data = DB::table('penjualans')
            ->join('detil_penjualans', 'penjualans.id', '=', 'detil_penjualans.penjualan_id')
            ->join('produks', 'detil_penjualans.produk_id', '=', 'produks.id')
            ->leftJoin('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
            ->leftJoin('users', 'users.id', '=', 'penjualans.user_id')
            ->leftJoin('pelanggans', 'pelanggans.id', '=', 'penjualans.pelanggan_id')
            ->whereDate('penjualans.tanggal', $tanggal)
            ->where('penjualans.status', 'selesai')
            ->select(
                'penjualans.nomor_transaksi',
                DB::raw('COALESCE(pelanggans.nama, "Pelanggan") as nama_pelanggan'),
                DB::raw('COALESCE(users.nama, "Kasir") as nama_kasir'),
                'produks.kode_produk',
                'produks.nama_produk',
                'kategoris.nama_kategori as kategori',
                'detil_penjualans.jumlah',
                'detil_penjualans.subtotal',
                DB::raw('(detil_penjualans.subtotal * 0.1) as pajak'),
                DB::raw('(detil_penjualans.subtotal + (detil_penjualans.subtotal * 0.1)) as total'),
                'penjualans.created_at'
            )
            ->orderBy('penjualans.id')
            ->get();

        $total_penjualan = $data->sum('subtotal');
        $total_pajak = $data->sum('pajak');
        $total_masuk = $data->sum('total');

        return view('laporan.pajak-harian', [
            'tanggal' => $tanggal,
            'data' => $data,
            'total_penjualan' => $total_penjualan,
            'total_pajak' => $total_pajak,
            'total_masuk' => $total_masuk
        ]);
    }


    public function pajakBulanan(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        // Query detail per-produk per-hari
        $data = DB::table('detil_penjualans as d')
            ->join('penjualans as t', 't.id', '=', 'd.penjualan_id')
            ->join('produks as p', 'p.id', '=', 'd.produk_id')
            ->join('kategoris as k', 'k.id', '=', 'p.kategori_id')
            ->whereMonth('t.tanggal', $bulan)
            ->whereYear('t.tanggal', $tahun)
            ->where('t.status', 'selesai')
            ->select(
                DB::raw("DATE_FORMAT(t.tanggal, '%d/%m/%Y') as tgl"),
                'p.kode_produk',
                'p.nama_produk',
                'k.nama_kategori as kategori',
                DB::raw('SUM(d.jumlah) as total_qty'),
                DB::raw('SUM(d.subtotal) as total_penjualan'),
                DB::raw('SUM(d.subtotal * 0.1) as total_pajak'),
                DB::raw('SUM(d.subtotal + (d.subtotal * 0.1)) as total_masuk')
            )
            ->groupBy('tgl', 'p.kode_produk', 'p.nama_produk', 'k.nama_kategori')
            ->orderBy(DB::raw("STR_TO_DATE(tgl, '%d/%m/%Y')"))
            ->get();

        // Hitung total keseluruhan
        $grand_penjualan = $data->sum('total_penjualan');
        $grand_pajak     = $data->sum('total_pajak');
        $grand_masuk     = $data->sum('total_masuk');

        $nama_bulan = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];
        $bulan_nama = $nama_bulan[$bulan - 1] ?? null;

        return view('laporan.pajak-bulanan', [
            'bulan' => $bulan_nama,
            'tahun' => $tahun,
            'data' => $data,
            'grand_penjualan' => $grand_penjualan,
            'grand_pajak' => $grand_pajak,
            'grand_masuk' => $grand_masuk
        ]);
    }
}
