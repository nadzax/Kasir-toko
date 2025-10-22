<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetilPenjualan;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use App\Models\Diskon;
use Jackiedo\Cart\Facades\Cart;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $penjualans = Penjualan::join('users', 'users.id', '=', 'penjualans.user_id')
            ->leftJoin('pelanggans', 'pelanggans.id', '=', 'penjualans.pelanggan_id')
            ->select(
                'penjualans.*',
                'users.nama as nama_kasir',
                'pelanggans.nama as nama_pelanggan'
            )
            ->orderBy('id', 'desc')
            ->when($search, function ($q, $search) {
                return $q->where('nomor_transaksi', 'like', "%{$search}%");
            })
            ->paginate();

        if ($search) {
            $penjualans->appends(['search' => $search]);
        }

        return view('transaksi.index', compact('penjualans'));
    }

    public function create(Request $request)
    {
        $cart = Cart::name($request->user()->id);
        $cart->destroy();

        return view('transaksi.create', [
            'nama_kasir' => $request->user()->nama,
            'tanggal' => date('d F Y')
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $cart = Cart::name($user->id);
        $cartDetails = $cart->getDetails();
        $allItems = $cartDetails->get('items');

        $request->validate([
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'cash' => 'required|numeric|min:0',
        ]);

        // cek stok
        $produkKurang = [];
        foreach ($allItems as $item) {
            $produk = Produk::find($item->id);
            if (!$produk || $produk->stok < $item->quantity) {
                $produkKurang[] = $produk?->nama_produk ?? 'Produk tidak ditemukan';
            }
        }

        if (!empty($produkKurang)) {
            return redirect()->route('transaksi.create')
                ->with('store', 'gagal')
                ->with('produk_kurang', $produkKurang);
        }

        // diskon
        $diskon = null;
        $diskonNominal = 0;
        $diskonPersen = 0;
        $total = $cartDetails->get('total');

        $diskonMinimalBelanja = Diskon::where('tipe', 'minimal_belanja')
            ->where('aktif', true)
            ->where('minimal_belanja', '<=', $total)
            ->orderBy('minimal_belanja', 'desc')
            ->first();

        if ($diskonMinimalBelanja) {
            $diskon = $diskonMinimalBelanja;
            $diskonNominal = $diskonMinimalBelanja->hitungDiskon($total);
            if ($diskonMinimalBelanja->jenis === 'persen') {
                $diskonPersen = $diskonMinimalBelanja->nilai;
            }
        }

        $totalSetelahDiskon = $total - $diskonNominal;

        if ($request->cash < $totalSetelahDiskon) {
            return redirect()->route('transaksi.create')
                ->withErrors(['cash' => 'Jumlah cash tidak mencukupi'])
                ->withInput();
        }

        $kembalian = $request->cash - $totalSetelahDiskon;

        $lastPenjualan = Penjualan::orderBy('id', 'desc')->first();
        $no = $lastPenjualan ? $lastPenjualan->id + 1 : 1;
        $no = sprintf("%04d", $no);

        $extraInfo = $cart->getExtraInfo();
        $pelangganId = $extraInfo['pelanggan']['id'] ?? null;

        $penjualan = Penjualan::create([
            'user_id' => $user->id,
            'pelanggan_id' => is_numeric($pelangganId) ? $pelangganId : null,
            'nomor_transaksi' => date('Ymd') . $no,
            'tanggal' => now(),
            'subtotal' => $cartDetails->get('subtotal'),
            'pajak' => $cartDetails->get('tax_amount'),
            'total' => $totalSetelahDiskon,
            'tunai' => $request->cash,
            'kembalian' => $kembalian,
            'diskon_id' => $diskon?->id,
            'diskon_nominal' => $diskonNominal,
            'diskon_persen' => $diskonPersen,
            'nama_pelanggan_custom' => !is_numeric($pelangganId) ? ($extraInfo['pelanggan']['nama'] ?? null) : null
        ]);

        foreach ($allItems as $item) {
            DetilPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'produk_id' => $item->id,
                'harga_produk' => $item->price,
                'jumlah' => $item->quantity,
                'subtotal' => $item->subtotal
            ]);

            $produk = Produk::find($item->id);
            if ($produk) {
                $produk->stok -= $item->quantity;
                $produk->save();
            }
        }

        $cart->destroy();

        return redirect()->route('transaksi.show', ['transaksi' => $penjualan->id]);
    }

    public function show(Request $request, Penjualan $transaksi)
    {
        $pelanggan = Pelanggan::find($transaksi->pelanggan_id);
        $user = User::find($transaksi->user_id);

        $detilPenjualan = DetilPenjualan::with('produk')
            ->where('penjualan_id', $transaksi->id)
            ->get();

        return view('transaksi.invoice', [
            'penjualan' => $transaksi,
            'pelanggan' => $pelanggan,
            'user' => $user,
            'detilPenjualan' => $detilPenjualan
        ]);
    }

    public function destroy(Request $request, Penjualan $transaksi)
    {
        $detilPenjualan = DetilPenjualan::where('penjualan_id', $transaksi->id)->get();

        foreach ($detilPenjualan as $detail) {
            $produk = Produk::find($detail->produk_id);
            if ($produk) {
                $produk->stok += $detail->jumlah;
                $produk->save();
            }
        }

        $transaksi->update(['status' => 'batal']);

        return back()->with('destroy', 'success');
    }

    public function produk(Request $request)
    {
        $search = $request->search;

        $produks = Produk::with('kategori:id,nama_kategori')
            ->select('id', 'kode_produk', 'nama_produk', 'kategori_id')
            ->when(
                $search,
                fn($q, $search) =>
                $q->where('nama_produk', 'like', "%{$search}%")
            )
            ->orderBy('nama_produk')
            ->take(15)
            ->get();

        return response()->json($produks);
    }

    public function pelanggan(Request $request)
    {
        $search = $request->search;
        $pelanggans = Pelanggan::select('id', 'nama')
            ->when($search, fn($q, $search) => $q->where('nama', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->take(15)
            ->get();

        return response()->json($pelanggans);
    }

    public function addPelanggan(Request $request)
    {
        $request->validate([
            'id' => ['required', 'exists:pelanggans,id']
        ]);

        $pelanggan = Pelanggan::find($request->id);
        $cart = Cart::name($request->user()->id);

        $cart->setExtraInfo([
            'pelanggan' => [
                'id' => $pelanggan->id,
                'nama' => $pelanggan->nama
            ]
        ]);

        return response()->json(['message' => 'Berhasil menambahkan pelanggan.']);
    }

    public function setPelangganUmum(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:150']
        ]);

        $cart = Cart::name($request->user()->id);

        $cart->setExtraInfo([
            'pelanggan' => [
                'id' => 'umum',
                'nama' => $request->nama
            ]
        ]);

        return response()->json(['message' => 'Pelanggan umum ditambahkan.']);
    }

    public function removePelanggan(Request $request)
    {
        $cart = Cart::name($request->user()->id);
        $extraInfo = $cart->getExtraInfo();

        if (is_array($extraInfo) && isset($extraInfo['pelanggan'])) {
            unset($extraInfo['pelanggan']);
            $cart->setExtraInfo($extraInfo);
        } else {
            $cart->setExtraInfo([]);
        }

        return response()->json(['message' => 'Pelanggan berhasil dihapus dari keranjang.']);
    }

    public function cetak(Penjualan $transaksi)
    {
        $pelanggan = Pelanggan::find($transaksi->pelanggan_id);
        $user = User::find($transaksi->user_id);

        $detilPenjualan = DetilPenjualan::with('produk')
            ->where('penjualan_id', $transaksi->id)
            ->get();

        return view('transaksi.cetak', [
            'penjualan' => $transaksi,
            'pelanggan' => $pelanggan,
            'user' => $user,
            'detilPenjualan' => $detilPenjualan
        ]);
    }
}
