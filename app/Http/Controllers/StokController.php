<?php

namespace App\Http\Controllers;

use App\Models\Expired;
use App\Models\Produk;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $stoks = Stok::join('produks', 'produks.id', 'stoks.produk_id')
            ->select('stoks.*', 'nama_produk')
            ->orderBy('stoks.id', 'desc')
            ->when($search, function ($q, $search) {
                return $q->where('tanggal', 'like', "%{$search}%");
            })
            ->paginate();

        if ($search) {
            $stoks->appends(['search' => $search]);
        }

        return view('stok.index', ['stoks' => $stoks]);
    }

    public function create()
    {
        return view('stok.create');
    }

    // Revisi di sini
    public function produk(Request $request)
    {
        $produks = Produk::with('kategori')
            ->select('id', 'nama_produk', 'kode_produk', 'kategori_id')
            ->where('nama_produk', 'like', "%{$request->search}%")
            ->take(15)
            ->orderBy('nama_produk')
            ->get();

        return response()->json($produks);
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => ['required', 'exists:produks,id'],
            'jumlah' => ['required', 'numeric'],
            'nama_suplier' => ['required', 'max:150'],
            'tanggal_expired' => ['nullable', 'date', 'after:today'],
        ], [], [
            'produk_id' => 'Nama produk',
            'tanggal_expired' => 'Tanggal expired',
        ]);

        $request->merge([
            'tanggal' => date('Y-m-d'),
        ]);

        Stok::create($request->all());

        $produk = Produk::find($request->produk_id);
        $produk->update([
            'stok' => $produk->stok + $request->jumlah,
        ]);

        return redirect()->route('stok.index')->with('store', 'success');
    }

    public function destroy(Stok $stok)
    {
        $produk = Produk::find($stok->produk_id);
        $produk->update([
            'stok' => $produk->stok - $stok->jumlah,
        ]);

        $stok->delete();

        return back()->with('destroy', 'success');
    }

    public function processExpired()
    {
        try {
            DB::beginTransaction();

            $expiredStoks = Stok::expired()->get();
            $processedCount = 0;

            foreach ($expiredStoks as $stok) {
                Expired::create([
                    'produk_id' => $stok->produk_id,
                    'jumlah' => $stok->jumlah,
                    'tanggal' => now()->toDateString(),
                    'nama_suplier' => $stok->nama_suplier,
                ]);

                $produk = Produk::find($stok->produk_id);
                $newStok = max(0, $produk->stok - $stok->jumlah);
                $produk->update(['stok' => $newStok]);

                $stok->delete();
                $processedCount++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'processed' => $processedCount
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function autoProcessExpired()
    {
        try {
            DB::beginTransaction();

            $expiredStoks = Stok::expired()->get();
            $processedCount = 0;

            foreach ($expiredStoks as $stok) {
                Expired::create([
                    'produk_id' => $stok->produk_id,
                    'jumlah' => $stok->jumlah,
                    'tanggal' => now()->toDateString(),
                    'nama_suplier' => $stok->nama_suplier,
                ]);

                $produk = Produk::find($stok->produk_id);
                $newStok = max(0, $produk->stok - $stok->jumlah);
                $produk->update(['stok' => $newStok]);

                $stok->delete();
                $processedCount++;
            }

            DB::commit();
            Log::info("Auto processed {$processedCount} expired items");

            return $processedCount;
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Auto process expired failed: " . $e->getMessage());
            throw $e;
        }
    }
}
