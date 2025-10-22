@extends('layouts.laporan', ['title' => 'Laporan Pajak Bulanan'])

@section('content')
<h2 class="text-center mb-4">Laporan Pajak Bulanan</h2>
<p><strong>Bulan:</strong> {{ $bulan }} {{ $tahun }}</p>
<p><strong>Jumlah Hari Ada Transaksi:</strong> {{ $data->count() }}</p>

{{-- Ringkasan --}}
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Ringkasan Pajak Bulanan</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>Total Penjualan (Belum Pajak)</th>
                        <td class="text-end">Rp {{ number_format($grand_penjualan,0,',','.') }}</td>
                    </tr>
                    <tr>
                        <th>Total Pajak</th>
                        <td class="text-end text-success">Rp {{ number_format($grand_pajak,0,',','.') }}</td>
                    </tr>
                    <tr>
                        <th>Total Masuk (Sudah Pajak)</th>
                        <td class="text-end fw-bold text-primary">Rp {{ number_format($grand_masuk,0,',','.') }}</td>
                    </tr>
                    <tr>
                        <th>Rata-rata Pajak per Hari</th>
                        <td class="text-end">
                            {{ $data->count() > 0 ? number_format($grand_pajak / $data->count(),0,',','.') : 0 }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Detail Harian --}}
<h4 class="mt-4">Detail Harian</h4>
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="thead-light">
            <tr>
                <th>Tanggal</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Qty</th>
                <th>Total Penjualan</th>
                <th>Total Pajak</th>
                <th>Total + Pajak</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->tgl }}</td>
                <td>{{ $row->kode_produk }}</td>
                <td>{{ $row->nama_produk }}</td>
                <td>{{ $row->kategori }}</td>
                <td class="text-end">{{ $row->total_qty }}</td>
                <td class="text-end">{{ number_format($row->total_penjualan,0,',','.') }}</td>
                <td class="text-end text-success">{{ number_format($row->total_pajak,0,',','.') }}</td>
                <td class="text-end fw-bold">{{ number_format($row->total_masuk,0,',','.') }}</td>

            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="table-secondary fw-bold">
                <td colspan="5" class="text-end">TOTAL</td>
                <td class="text-end">Rp {{ number_format($grand_penjualan,0,',','.') }}</td>
                <td class="text-end text-success">Rp {{ number_format($grand_pajak,0,',','.') }}</td>
                <td class="text-end text-primary">Rp {{ number_format($grand_masuk,0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection