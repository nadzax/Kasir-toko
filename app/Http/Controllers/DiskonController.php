<?php

namespace App\Http\Controllers;

use App\Models\Diskon;
use App\Models\Produk;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DiskonController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $diskons = Diskon::with('produk')
            ->orderBy('id', 'desc')
            ->when($search, function ($q, $search) {
                return $q->where('nama', 'like', "%{$search}%");
            })
            ->paginate();

        if ($search) {
            $diskons->appends(['search' => $search]);
        }

        return view('diskon.index', [
            'diskons' => $diskons
        ]);
    }

    public function create()
    {
        $produks = Produk::orderBy('nama_produk')->get();
        
        return view('diskon.create', [
            'produks' => $produks
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'nama' => ['required', 'max:255'],
            'jenis' => ['required', 'in:persen,nominal'],
            'nilai' => ['required', 'numeric', 'min:0'],
            'tipe' => ['required', 'in:minimal_belanja,produk'],
            'aktif' => ['boolean'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ];

        // Validasi khusus berdasarkan tipe
        if ($request->tipe === 'minimal_belanja') {
            $rules['minimal_belanja'] = ['required', 'numeric', 'min:0'];
        } else {
            $rules['produk_id'] = ['required', 'exists:produks,id'];
        }

        // Validasi khusus untuk persen
        if ($request->jenis === 'persen') {
            $rules['nilai'][] = 'max:100';
        }

        $request->validate($rules, [
            'nilai.max' => 'Nilai persen tidak boleh lebih dari 100',
            'minimal_belanja.required' => 'Minimal belanja harus diisi untuk diskon minimal belanja',
            'produk_id.required' => 'Produk harus dipilih untuk diskon produk',
            'tanggal_berakhir.after_or_equal' => 'Tanggal berakhir harus sama atau setelah tanggal mulai'
        ]);

        // Parse tanggal dengan waktu
        $tanggalMulai = null;
        $tanggalBerakhir = null;

        if ($request->tanggal_mulai) {
            $tanggalMulai = Carbon::createFromFormat('Y-m-d\TH:i', $request->tanggal_mulai);
        }

        if ($request->tanggal_berakhir) {
            $tanggalBerakhir = Carbon::createFromFormat('Y-m-d\TH:i', $request->tanggal_berakhir);
        }

        Diskon::create([
            'nama' => $request->nama,
            'jenis' => $request->jenis,
            'nilai' => $request->nilai,
            'tipe' => $request->tipe,
            'minimal_belanja' => $request->tipe === 'minimal_belanja' ? $request->minimal_belanja : null,
            'produk_id' => $request->tipe === 'produk' ? $request->produk_id : null,
            'aktif' => $request->has('aktif'),
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_berakhir' => $tanggalBerakhir
        ]);

        return redirect()->route('diskon.index')->with('store', 'success');
    }

    public function show(Diskon $diskon)
    {
        abort(404);
    }

    public function edit(Diskon $diskon)
    {
        $produks = Produk::orderBy('nama_produk')->get();
        
        return view('diskon.edit', [
            'diskon' => $diskon,
            'produks' => $produks
        ]);
    }

    public function update(Request $request, Diskon $diskon)
    {
        $rules = [
            'nama' => ['required', 'max:255'],
            'jenis' => ['required', 'in:persen,nominal'],
            'nilai' => ['required', 'numeric', 'min:0'],
            'tipe' => ['required', 'in:minimal_belanja,produk'],
            'aktif' => ['boolean'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ];

        // Validasi khusus berdasarkan tipe
        if ($request->tipe === 'minimal_belanja') {
            $rules['minimal_belanja'] = ['required', 'numeric', 'min:0'];
        } else {
            $rules['produk_id'] = ['required', 'exists:produks,id'];
        }

        // Validasi khusus untuk persen
        if ($request->jenis === 'persen') {
            $rules['nilai'][] = 'max:100';
        }

        $request->validate($rules, [
            'nilai.max' => 'Nilai persen tidak boleh lebih dari 100',
            'minimal_belanja.required' => 'Minimal belanja harus diisi untuk diskon minimal belanja',
            'produk_id.required' => 'Produk harus dipilih untuk diskon produk',
            'tanggal_berakhir.after_or_equal' => 'Tanggal berakhir harus sama atau setelah tanggal mulai'
        ]);

        // Parse tanggal dengan waktu
        $tanggalMulai = null;
        $tanggalBerakhir = null;

        if ($request->tanggal_mulai) {
            $tanggalMulai = Carbon::createFromFormat('Y-m-d\TH:i', $request->tanggal_mulai);
        }

        if ($request->tanggal_berakhir) {
            $tanggalBerakhir = Carbon::createFromFormat('Y-m-d\TH:i', $request->tanggal_berakhir);
        }

        $diskon->update([
            'nama' => $request->nama,
            'jenis' => $request->jenis,
            'nilai' => $request->nilai,
            'tipe' => $request->tipe,
            'minimal_belanja' => $request->tipe === 'minimal_belanja' ? $request->minimal_belanja : null,
            'produk_id' => $request->tipe === 'produk' ? $request->produk_id : null,
            'aktif' => $request->has('aktif'),
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_berakhir' => $tanggalBerakhir
        ]);

        return redirect()->route('diskon.index')->with('update', 'success');
    }

    public function destroy(Diskon $diskon)
    {
        $diskon->delete();

        return back()->with('destroy', 'success');
    }

    /**
     * Toggle status aktif/nonaktif diskon
     */
    public function toggleStatus(Diskon $diskon)
    {
        $diskon->update([
            'aktif' => !$diskon->aktif
        ]);

        $status = $diskon->aktif ? 'diaktifkan' : 'dinonaktifkan';
        
        return back()->with('toggle', 'success')->with('status_message', "Diskon berhasil {$status}");
    }
}