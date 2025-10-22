@extends('layouts.laporan', ['title' => 'Laporan Laba Rugi Bulanan'])

@section('content')
<h1 class="text-center">Laporan Laba Rugi Bulanan</h1>

<p>Periode : {{ $bulan }} {{ request()->tahun }}</p>
<p>Jumlah Transaksi : {{ $jumlah_transaksi }}</p>

<!-- Ringkasan Laba Rugi -->
<div class="row mb-4">
    <!-- Ringkasan Laba Rugi -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Ringkasan Laba Rugi</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td>Total Pendapatan</td>
                        <td class="text-right">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Harga Pokok Penjualan (HPP)</td>
                        <td class="text-right">Rp {{ number_format($total_hpp, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="border-top">
                        <td><strong>Laba Bersih</strong></td>
                        <td class="text-right">
                            <strong class="{{ $laba_bersih >= 0 ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($laba_bersih, 0, ',', '.') }}
                            </strong>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Margin Laba</strong></td>
                        <td class="text-right">
                            <strong class="{{ $margin_laba >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($margin_laba, 2) }}%
                            </strong>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Ringkasan Kerugian -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Ringkasan Kerugian</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td>Total Kerugian</td>
                        <td class="text-right">
                            <span class="text-danger">
                                Rp {{ number_format(abs($total_kerugian), 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Jumlah Produk Rugi</td>
                        <td class="text-right">
                            <span class="{{ $jumlah_produk_rugi > 0 ? 'text-danger' : 'text-success' }}">
                                {{ $jumlah_produk_rugi }} Produk
                            </span>
                        </td>
                    </tr>
                    @if($total_pendapatan > 0)
                    <tr>
                        <td>% Kerugian dari Total Pendapatan</td>
                        <td class="text-right">
                            <span class="text-danger">
                                {{ number_format((abs($total_kerugian) / $total_pendapatan) * 100, 2) }}%
                            </span>
                        </td>
                    </tr>
                    @endif
                    <tr class="border-top">
                        <td><strong>Status</strong></td>
                        <td class="text-right">
                            @if($jumlah_produk_rugi == 0)
                                <span class="badge badge-success">Tidak Ada Kerugian</span>
                            @elseif($jumlah_produk_rugi <= 2)
                                <span class="badge badge-warning">Kerugian Minimal</span>
                            @else
                                <span class="badge badge-danger">Perlu Perhatian</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Detail Produk Rugi (jika ada) -->
@if(!empty($produk_rugi))
<h3 class="text-danger">Daftar Produk dengan Kerugian</h3>
<table class="table table-bordered table-sm mb-4">
    <thead class="thead-light bg-danger text-white">
        <tr>
            <th>No</th>
            <th>Kode Produk</th>
            <th>Kategori</th>
            <th>Nama Produk</th>
            <th>Qty</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Total Pendapatan</th>
            <th>Total HPP</th>
            <th>Kerugian</th>
            <th>Margin (%)</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @foreach ($produk_rugi as $produk)
        @php
            $margin = $produk['total_pendapatan'] > 0 ? (($produk['laba'] / $produk['total_pendapatan']) * 100) : 0;
        @endphp
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $produk['kode_produk'] }}</td>
            <td>{{ $produk['kategori'] }}</td>
            <td>{{ $produk['nama_produk'] }}</td>
            <td>{{ $produk['jumlah'] }}</td>
            <td>{{ number_format($produk['harga_beli'], 0, ',', '.') }}</td>
            <td>{{ number_format($produk['harga_jual'], 0, ',', '.') }}</td>
            <td>{{ number_format($produk['total_pendapatan'], 0, ',', '.') }}</td>
            <td>{{ number_format($produk['total_hpp'], 0, ',', '.') }}</td>
            <td class="text-danger">
                {{ number_format($produk['laba'], 0, ',', '.') }}
            </td>
            <td class="text-danger">
                {{ number_format($margin, 2) }}%
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot class="bg-light">
        <tr>
            <th colspan="9">Total Kerugian</th>
            <th class="text-danger">{{ number_format($total_kerugian, 0, ',', '.') }}</th>
            <th></th>
        </tr>
    </tfoot>
</table>
@endif

<!-- Detail Per Hari -->
<h3>Detail Laba Rugi Per Hari</h3>
<table class="table table-bordered table-sm mb-4">
    <thead class="thead-light">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Transaksi</th>
            <th>Pendapatan</th>
            <th>HPP</th>
            <th>Laba</th>
            <th>Margin (%)</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @foreach ($detail_harian as $hari)
        @php
            $margin_hari = $hari['pendapatan'] > 0 ? (($hari['laba'] / $hari['pendapatan']) * 100) : 0;
        @endphp
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $hari['tanggal'] }}</td>
            <td>{{ $hari['transaksi'] }}</td>
            <td>{{ number_format($hari['pendapatan'], 0, ',', '.') }}</td>
            <td>{{ number_format($hari['hpp'], 0, ',', '.') }}</td>
            <td class="{{ $hari['laba'] >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($hari['laba'], 0, ',', '.') }}
            </td>
            <td class="{{ $margin_hari >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($margin_hari, 2) }}%
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot class="thead-light">
        <tr>
            <th colspan="2">Total</th>
            <th>{{ $jumlah_transaksi }}</th>
            <th>{{ number_format($total_pendapatan, 0, ',', '.') }}</th>
            <th>{{ number_format($total_hpp, 0, ',', '.') }}</th>
            <th class="{{ $laba_bersih >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($laba_bersih, 0, ',', '.') }}
            </th>
            <th class="{{ $margin_laba >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($margin_laba, 2) }}%
            </th>
        </tr>
    </tfoot>
</table>

<!-- Detail Per Produk -->
<h3>Detail Laba Rugi Per Produk</h3>
<table class="table table-bordered table-striped">
    <thead class="thead-light">
        <tr>
            <th>No</th>
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Qty</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Total Pendapatan</th>
            <th>Total HPP</th>
            <th>Laba</th>
            <th>Margin (%)</th>
        </tr>
    </thead>
    <tbody>
    @php
        $no = 1;
        $total_qty = 0;
    @endphp

    @foreach ($detail_produk as $produk)
        @php
            $margin = $produk['total_pendapatan'] > 0
                ? ($produk['laba'] / $produk['total_pendapatan']) * 100
                : 0;
            $total_qty += $produk['jumlah'];
        @endphp

        <tr class="{{ $produk['laba'] < 0 ? 'bg-danger-light' : '' }}">
            <td>{{ $no++ }}</td>
            <td>{{ $produk['kode_produk'] }}</td>
            <td>{{ $produk['nama_produk'] }}</td>
            <td>{{ $produk['kategori'] }}</td>
            <td>{{ $produk['jumlah'] }}</td>
            <td>{{ number_format($produk['harga_beli'], 0, ',', '.') }}</td>
            <td>{{ number_format($produk['harga_jual'], 0, ',', '.') }}</td>
            <td>{{ number_format($produk['total_pendapatan'], 0, ',', '.') }}</td>
            <td>{{ number_format($produk['total_hpp'], 0, ',', '.') }}</td>
            <td class="{{ $produk['laba'] >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($produk['laba'], 0, ',', '.') }}
            </td>
            <td class="{{ $margin >= 0 ? 'text-success' : 'text-danger' }}">
                {{ number_format($margin, 2) }}%
            </td>
        </tr>
    @endforeach
</tbody>

   <tfoot class="thead-light">
    <tr>
        <th>Total</th>
        <td></td>
        <td></td>
        <td></td>
        <td>{{ $total_qty }}</td>
        <td></td>
        <td></td>
        <td>{{ number_format($total_pendapatan, 0, ',', '.') }}</td>
        <td>{{ number_format($total_hpp, 0, ',', '.') }}</td>
        <td class="{{ $laba_bersih >= 0 ? 'text-success' : 'text-danger' }}">
            {{ number_format($laba_bersih, 0, ',', '.') }}
        </td>
        <td class="{{ $margin_laba >= 0 ? 'text-success' : 'text-danger' }}">
            {{ number_format($margin_laba, 2) }}%
        </td>
    </tr>
</tfoot>

</table>

@if(empty($detail_harian))
<div class="alert alert-info text-center">
    <h5>Tidak ada data penjualan pada bulan {{ $bulan }} {{ request()->tahun }}</h5>
</div>
@endif

@endsection