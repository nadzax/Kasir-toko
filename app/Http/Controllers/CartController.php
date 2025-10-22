<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Diskon;
use Jackiedo\Cart\Facades\Cart;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::name($request->user()->id);

        $cart->applyTax([
            'id' => 1,
            'rate' => 10,
            'title' => 'Pajak PPN 10%'
        ]);

        $cartDetails = $cart->getDetails();
        $response = $cartDetails->toArray();

        // Cek diskon minimal belanja (dengan validasi periode dan status)
        $diskonMinimalBelanja = $this->cekDiskonMinimalBelanja($cartDetails->get('total'));

        if ($diskonMinimalBelanja) {
            $diskonNominal = $diskonMinimalBelanja->hitungDiskon($cartDetails->get('total'));
            $totalAfterDiscount = $cartDetails->get('total') - $diskonNominal;

            $response['diskon'] = [
                'id' => $diskonMinimalBelanja->id,
                'nama' => $diskonMinimalBelanja->nama,
                'jenis' => $diskonMinimalBelanja->jenis,
                'nilai' => $diskonMinimalBelanja->nilai,
                'tipe' => $diskonMinimalBelanja->tipe
            ];
            $response['diskon_nominal'] = $diskonNominal;
            $response['total_after_discount'] = $totalAfterDiscount;
        }

        return response()->json($response);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => ['required', 'exists:produks,kode_produk'],
            'quantity' => ['sometimes', 'integer', 'min:1']
        ]);

        $produk = Produk::where('kode_produk', $request->kode_produk)->first();

        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $quantity = $request->input('quantity', 1);

        // Cek diskon
        $diskonProduk = Diskon::where('tipe', 'produk')
            ->where('produk_id', $produk->id)
            ->where('aktif', true)
            ->get()
            ->filter(fn($diskon) => $diskon->isBerlaku())
            ->first();

        $hargaFinal = $produk->harga;
        $diskonNominal = 0;

        if ($diskonProduk) {
            $diskonNominal = $diskonProduk->hitungDiskon(null, $produk->harga);
            $hargaFinal = $produk->harga - $diskonNominal;
        }

        $cart = Cart::name($request->user()->id);

        // Cek apakah produk sudah ada di cart
        $existingItem = collect($cart->getItems())->first(function ($item) use ($produk) {
            return $item->getId() == $produk->id;
        });

        if ($existingItem) {
            // Jika produk sudah ada, update quantity
            $cart->updateItem($existingItem->getHash(), [
                'quantity' => $existingItem->getQuantity() + $quantity
            ]);
        } else {
            // Jika belum ada, tambahkan produk baru
            $cart->addItem([
                'id' => $produk->id,
                'title' => $produk->nama_produk,
                'quantity' => $quantity,
                'price' => $hargaFinal,
                'extra_info' => [
                    'harga_asli' => $produk->harga,
                    'diskon_produk' => $diskonProduk ? $diskonProduk->id : null,
                    'diskon_nominal' => $diskonProduk ? $diskonNominal : 0
                ]
            ]);
        }


        return response()->json(['message' => 'Produk berhasil ditambahkan ke keranjang.']);
    }


    public function update(Request $request, $hash)
    {
        $request->validate([
            'qty' => ['required', 'in:-1,1']
        ]);

        $cart = Cart::name($request->user()->id);
        $item = $cart->getItem($hash);

        if (!$item) {
            return abort(404);
        }

        $cart->updateItem($item->getHash(), [
            'quantity' => $item->getQuantity() + $request->qty
        ]);

        return response()->json(['message' => 'Berhasil diupdate.']);
    }

    public function destroy(Request $request, $hash)
    {
        $cart = Cart::name($request->user()->id);
        $cart->removeItem($hash);

        return response()->json(['message' => 'Berhasil dihapus.']);
    }

    public function clear(Request $request)
    {
        $cart = Cart::name($request->user()->id);
        $cart->destroy();

        return back();
    }

    private function cekDiskonMinimalBelanja($totalBelanja)
    {
        return Diskon::where('tipe', 'minimal_belanja')
            ->where('aktif', true)
            ->where('minimal_belanja', '<=', $totalBelanja)
            ->get()
            ->filter(function ($diskon) {
                return $diskon->isBerlaku();
            })
            ->sortByDesc('minimal_belanja')
            ->first();
    }
}
