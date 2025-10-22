<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use App\Models\Expired;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = User::selectRaw('count(*) as jumlah')->first();
        $pelanggan = Pelanggan::selectRaw('count(*) as jumlah')->first();
        $kategori = Kategori::selectRaw('count(*) as jumlah')->first();
        $produk = Produk::selectRaw('count(*) as jumlah')->first();
        $expired = Expired::selectRaw('count(*) as jumlah')->first();

        // =============================
        // Grafik Transaksi Harian (atas)
        // =============================

        $startDate = Carbon::now()->startOfMonth();
        $endDate   = Carbon::now()->endOfMonth();

        $penjualan = Penjualan::select(
            DB::raw('SUM(total) as jumlah_total'),
            DB::raw("DATE(tanggal) as tgl")
        )
            ->where('status', '!=', 'batal')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy('tgl')
            ->get()
            ->keyBy('tgl');

        $labels = [];
        $data   = [];

        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        $periode = new \DatePeriod(
            $startDate,
            new \DateInterval('P1D'),
            $endDate->copy()->addDay()
        );

        foreach ($periode as $date) {
            $tgl = $date->format('Y-m-d'); // key sama dengan hasil query
            $hari = $namaHari[$date->format('w')];

            // Tampilkan label seperti "01 Sen"
            $labels[] = $date->format('d') . ' ' . $hari;

            // Ambil nilai transaksi jika ada, jika tidak -> 0
            $data[] = isset($penjualan[$tgl]) ? (float) $penjualan[$tgl]->jumlah_total : 0;
        }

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

        $label = 'Transaksi ' . $nama_bulan[$startDate->month - 1] . ' ' . $startDate->year;


        // =============================
        // Grafik Produk Terlaris (bawah)
        // =============================
        $filterType = $request->get('filter', 'monthly'); // default bulanan
        $date = $request->get('date', Carbon::now()->toDateString());
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $produkTerlaris = DB::table('detil_penjualans')
            ->join('produks', 'detil_penjualans.produk_id', '=', 'produks.id')
            ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
            ->join('penjualans', 'detil_penjualans.penjualan_id', '=', 'penjualans.id') // join ke penjualans
            ->select(
                'produks.kode_produk as kode_produk',
                'produks.nama_produk as nama',
                'kategoris.nama_kategori as kategori',
                DB::raw('SUM(detil_penjualans.jumlah) as total_terjual')
            )
            ->when($filterType === 'daily', function ($q) use ($date) {
                $q->whereDate('penjualans.tanggal', $date); // pakai tanggal
            })
            ->when($filterType === 'monthly', function ($q) use ($month, $year) {
                $q->whereMonth('penjualans.tanggal', $month)
                    ->whereYear('penjualans.tanggal', $year);
            })
            ->when($filterType === 'yearly', function ($q) use ($year) {
                $q->whereYear('penjualans.tanggal', $year);
            })
            ->groupBy('produks.kode_produk', 'produks.nama_produk', 'kategoris.nama_kategori')
            ->orderBy('total_terjual', 'asc')
            ->get();

        $produkLabels = $produkTerlaris->pluck('nama');
        $produkData   = $produkTerlaris->pluck('total_terjual');

        // =============================
        // Produk Tidak Terjual
        // =============================
        $produkTidakTerjual = DB::table('produks')
            ->leftJoin('detil_penjualans', 'produks.id', '=', 'detil_penjualans.produk_id')
            ->leftJoin('penjualans', function ($join) use ($month, $year) {
                $join->on('detil_penjualans.penjualan_id', '=', 'penjualans.id')
                    ->whereMonth('penjualans.created_at', $month)
                    ->whereYear('penjualans.created_at', $year);
            })

            ->leftJoin('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
            ->select(
                'produks.kode_produk as kode_produk',
                'produks.nama_produk as nama',
                'kategoris.nama_kategori as kategori',
                DB::raw('IFNULL(SUM(detil_penjualans.jumlah), 0) as total_terjual')
            )
            ->groupBy('produks.kode_produk', 'produks.nama_produk', 'kategoris.nama_kategori')
            ->havingRaw('total_terjual = 0')
            ->orderBy('produks.nama_produk')
            ->get();


        // =============================
        // Produk Akan Expired Besok (H-1)
        // =============================
        $besok = Carbon::tomorrow()->toDateString();

        $expired_besok = DB::table('stoks')
            ->join('produks', 'stoks.produk_id', '=', 'produks.id')
            ->whereDate('stoks.tanggal_expired', $besok)
            ->select('produks.nama_produk', 'stoks.jumlah', 'stoks.tanggal_expired')
            ->get();

        return view('welcome', [
            'user' => $user,
            'pelanggan' => $pelanggan,
            'kategori' => $kategori,
            'produk' => $produk,
            'expired' => $expired,
            'expired_besok' => $expired_besok, // kirim ke view
            'cart' => [
                'label' => $label,
                'labels' => json_encode($labels),
                'data' => json_encode($data)
            ],
            'produk_chart' => [
                'labels' => json_encode($produkLabels),
                'data' => json_encode($produkData),
                'detail' => $produkTerlaris
            ],
            'produk_tidak_terjual' => $produkTidakTerjual, // <=== Tambahkan ini
            'filterType' => $filterType,
            'date' => $date,
            'month' => $month,
            'year' => $year,
        ]);
    }
}
