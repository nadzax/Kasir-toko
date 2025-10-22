@extends('layouts.laporan', ['title' => 'Laporan Pajak Harian'])

@section('content')
<h2 class="text-center mb-4">Laporan Pajak Harian</h2>
<p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</p>
<p><strong>Jumlah Transaksi:</strong> {{ $data->count() }}</p>

{{-- Ringkasan --}}
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Ringkasan Pajak</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>Total Penjualan (Belum Pajak)</th>
                        <td class="text-end">Rp {{ number_format($total_penjualan,0,',','.') }}</td>
                    </tr>
                    <tr>
                        <th>Total Pajak</th>
                        <td class="text-end text-success">Rp {{ number_format($total_pajak,0,',','.') }}</td>
                    </tr>
                    <tr>
                        <th>Total Masuk (Sudah Pajak)</th>
                        <td class="text-end fw-bold text-primary">Rp {{ number_format($total_masuk,0,',','.') }}</td>
                    </tr>
                    <tr>
                        <th>Rata-rata Pajak per Transaksi</th>
                        <td class="text-end">
                            {{ $data->count() > 0 ? number_format($total_pajak / $data->count(),0,',','.') : 0 }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Detail Transaksi --}}
<h4 class="mt-4">Detail Transaksi</h4>
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="thead-light">
            <tr>
                <th>No</th>
                <th>No Transaksi</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Pelanggan</th>
                <th>Qty</th>
                <th>Kasir</th>
                <th>Waktu</th>
                <th>Subtotal</th>
                <th>Pajak</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $row)
            <tr>
                <td class="text-end">{{ $i+1 }}</td>
                <td>{{ $row->nomor_transaksi }}</td>
                <td>{{ $row->kode_produk }}</td>
                <td>{{ $row->nama_produk }}</td>
                <td>{{ $row->kategori }}</td>
                <td class="text-end">{{ $row->jumlah }}</td>
                <td>{{ $row->nama_pelanggan }}</td>
                <td>{{ $row->nama_kasir }}</td>
                <td class="text-end">{{ \Carbon\Carbon::parse($row->created_at)->format('H:i:s') }}</td>
                <td class="text-end">{{ number_format($row->subtotal,0,',','.') }}</td>
                <td class="text-end text-success">{{ number_format($row->pajak,0,',','.') }}</td>
                <td class="text-end fw-bold">{{ number_format($row->total,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr class="table-secondary fw-bold">
                <td colspan="9" class="text-end">TOTAL</td>
                <td class="text-end">Rp {{ number_format($total_penjualan,0,',','.') }}</td>
                <td class="text-end text-success">Rp {{ number_format($total_pajak,0,',','.') }}</td>
                <td class="text-end text-primary">Rp {{ number_format($total_masuk,0,',','.') }}</td>
            </tr>
        </tfoot>

    </table>
</div>
@endsection