@extends('layouts.laporan',['title'=>'Laporan Harian'])
@section('content')

<h1 class="text-center">Laporan Harian</h1>

<p>Tanggal : {{ date('d/m/Y', strtotime( request()->tanggal )) }}</p>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>No. Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Kasir</th>
            <th>Kode Produk</th>
            <th>Kategori</th>
            <th>Nama Produk</th>
            <th>Status</th>
            <th>Waktu</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($penjualan as $key => $row)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $row->nomor_transaksi }}</td>
            <td>{{ $row->pelanggan->nama ?? 'Pelanggan' }}</td>
            <td>{{ $row->user->nama ?? '-' }}</td>

            {{-- KODE PRODUK --}}
            <td>
                @foreach($row->detilPenjualans as $detil)
                    - {{ $detil->produk->kode_produk }} <br>
                @endforeach
            </td>

            {{-- KATEGORI --}}
            <td>
                @foreach($row->detilPenjualans as $detil)
                    - {{ $detil->produk->kategori->nama_kategori ?? '-' }} <br>
                @endforeach
            </td>

            {{-- NAMA PRODUK --}}
            <td>
                @foreach($row->detilPenjualans as $detil)
                    - {{ $detil->produk->nama_produk }} ({{ $detil->jumlah }}) <br>
                @endforeach
            </td>

            <td>{{ ucwords($row->status) }}</td>
            <td>{{ date('H:i:s', strtotime($row->tanggal)) }}</td>
            <td>{{ number_format($row->total, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>

    <tfoot>
        <tr>
            <th colspan="9" class="text-end">Jumlah Total</th>
            <th>{{ number_format($penjualan->where('status', 'selesai')->sum('total'), 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>

@endsection
