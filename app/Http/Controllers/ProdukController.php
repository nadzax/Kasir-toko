<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $produks = Produk::join('kategoris', 'kategoris.id', 'produks.kategori_id')
            ->orderBy('produks.id')
            ->select('produks.*', 'nama_kategori')
            ->when($search, function ($q, $search) {
                return $q->where('kode_produk', 'like', "%{$search}%")
                    ->orWhere('nama_produk', 'like', "%{$search}%");
            })
            ->paginate();

        if ($search)
            $produks->appends(['search' => $search]);
        return view('produk.index', [
            'produks' => $produks
        ]);
    }

    public function create()
    {
        $dataKategori = Kategori::orderBy('nama_kategori')->get();

        $kategoris = [
            ['', 'Pilih Kategori']
        ];

        foreach ($dataKategori as $kategori) {
            $kategoris[] = [$kategori->id, $kategori->nama_kategori];
        }

        return view('produk.create', [
            'kategoris' => $kategoris
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => ['required', 'max:250', 'unique:produks,kode_produk'],
            'nama_produk' => ['required', 'max:150', 'regex:/^[A-Za-z0-9\s\/\+\-\.\(\)\%\,]+$/'],
            'harga' => ['required', 'numeric'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ], [
            'nama_produk.regex' => 'Nama produk hanya boleh berisi huruf, angka, spasi, dan simbol / + - . , ( ) %',
            'harga_beli.required' => 'Harga beli harus diisi.',
            'harga_beli.numeric' => 'Harga beli harus berupa angka.',
            'harga_beli.min' => 'Harga beli tidak boleh kurang dari 0.',
        ]);

        Produk::create([
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'harga_beli' => $request->harga_beli,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('produk.index')->with('store', 'success');
    }

    public function show(Produk $produk)
    {
        abort(404);
    }

    public function edit(Produk $produk)
    {
        $dataKategori = Kategori::orderBy('nama_kategori')->get();

        $kategoris = ['' => 'Pilih Kategori:']; 
        foreach ($dataKategori as $kategori) {
            $kategoris[$kategori->id] = $kategori->nama_kategori;
        }

        return view('produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kode_produk' => ['required', 'max:250', 'unique:produks,kode_produk,' . $produk->id],
            'nama_produk' => ['required', 'max:150', 'regex:/^[A-Za-z0-9\s\/\+\-\.\(\)\%\,]+$/'],
            'harga' => ['required', 'numeric'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ], [
            'nama_produk.regex' => 'Nama produk hanya boleh berisi huruf, angka, spasi, dan simbol / + - . , ( ) %',
            'harga_beli.required' => 'Harga beli harus diisi.',
            'harga_beli.numeric' => 'Harga beli harus berupa angka.',
            'harga_beli.min' => 'Harga beli tidak boleh kurang dari 0.',
        ]);

        $produk->update([
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'harga_beli' => $request->harga_beli,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('produk.index')->with('update', 'success');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return back()->with('destroy', 'success');
    }
}