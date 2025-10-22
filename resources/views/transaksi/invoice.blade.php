@extends('layouts.main', ['title' => 'Invoice'])
@section('title-content')
<i class="fas fa-file-invoice mr-2"></i>
Invoice
@endsection

@section('content')
@if (session('destroy') == 'success')
<x-alert type="success">
    <strong>Berhasil dibatalkan!</strong> Transaksi berhasil dibatalkan.
</x-alert>
@endif
<div class="card card-orange card-outline">
    <div class="card-header">
        <div class="row">
            <div class="col">
                <p>Nama Pelanggan : {{ $pelanggan->nama ?? 'Pelanggan' }}</p>
                <p>No. Telepon : {{ $pelanggan->nomor_tlp ?? '-' }}</p>
                <p>Alamat : {{ $pelanggan->alamat ?? '-' }}</p>

            </div>
            <div class="col">
                <p>Tgl. Transaksi : {{ date('d/m/Y H:i:s', strtotime($penjualan->tanggal)) }}</p>
                <p>Kasir : {{ $user->nama }}</p>
                <p>
                    @if ($penjualan->status == 'selesai')
                    <span class="badge badge-success">
                        <i class="fas fa-check mr-1"></i>Selesai
                    </span>
                    @endif
                    @if ($penjualan->status == 'batal')
                    <span class="badge badge-danger">
                        <i class="fas fa-times mr-1"></i>Dibatalkan
                    </span>
                    @endif
                </p>
                @if($penjualan->diskon_id && $penjualan->diskon_nominal > 0)
                <p>
                    <span class="badge badge-info">
                        <i class="fas fa-tag mr-1"></i>
                        Diskon: {{ $penjualan->diskon->nama ?? 'Diskon Otomatis' }}
                        @if($penjualan->diskon_persen > 0)
                        ({{ $penjualan->diskon_persen }}%)
                        @endif
                    </span>
                </p>
                @endif
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Diskon</th>
                    <th>Sub Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detilPenjualan as $key => $item)
                @php
                // PERBAIKAN KUNCI: Menggunakan harga asli dari data yang sudah diambil di controller
                $hargaAsli = $item->harga_asli ?? $item->harga_produk; // Harga asli dari master produk
                $jumlah = $item->jumlah;
                $subtotalSebelumDiskon = $hargaAsli * $jumlah;
                $subtotalSetelahDiskon = $item->subtotal;

                // Diskon per item (dari diskon produk individual)
                $diskonPerItem = $subtotalSebelumDiskon - $subtotalSetelahDiskon;

                // Hitung proporsi diskon minimal belanja untuk item ini
                $proporsiDiskonMinimal = 0;
                if ($penjualan->diskon_nominal > 0 && $penjualan->subtotal > 0) {
                $proporsiItem = $subtotalSetelahDiskon / $penjualan->subtotal;
                $proporsiDiskonMinimal = $penjualan->diskon_nominal * $proporsiItem;
                }

                // Total diskon untuk item ini (diskon item + proporsi diskon minimal)
                $totalDiskonItem = $diskonPerItem + $proporsiDiskonMinimal;

                // Harga per unit setelah diskon produk (untuk tampilan)
                $hargaPerUnitSetelahDiskon = $diskonPerItem > 0 ? ($subtotalSetelahDiskon / $jumlah) : $hargaAsli;
                @endphp
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        {{ $item->nama_produk }}
                        @if($diskonPerItem > 0)
                        <br><small class="badge badge-success">
                            <i class="fas fa-tag"></i> Diskon Produk
                        </small>
                        @endif
                    </td>
                    <td>{{ $jumlah }}</td>
                    <td>
                        @if($diskonPerItem > 0)
                        {{-- Harga Asli dicoret --}}
                        <div class="mb-1">
                            <span class="text-danger" style="text-decoration: line-through;">
                                Rp {{ number_format($hargaAsli, 0, ',', '.') }}
                            </span>
                        </div>
                        {{-- Harga Setelah Diskon --}}
                        <div>
                            <span class="text-success font-weight-bold">
                                Rp {{ number_format($hargaPerUnitSetelahDiskon, 0, ',', '.') }}
                            </span>
                        </div>
                        @else
                        Rp {{ number_format($hargaAsli, 0, ',', '.') }}
                        @endif
                    </td>
                    <td>
                        @if($totalDiskonItem > 0)
                        <div class="text-success">
                            <div class="font-weight-bold">
                                <i class="fas fa-tag mr-1"></i>
                                Rp {{ number_format($totalDiskonItem, 0, ',', '.') }}
                            </div>
                            @if($diskonPerItem > 0 && $proporsiDiskonMinimal > 0)
                            <small class="text-muted d-block mt-1">
                                <div>Item: Rp {{ number_format($diskonPerItem, 0, ',', '.') }}</div>
                                <div>Minimal: Rp {{ number_format($proporsiDiskonMinimal, 0, ',', '.') }}</div>
                            </small>
                            @elseif($diskonPerItem > 0)
                            <small class="text-muted d-block mt-1">Diskon Produk</small>
                            @elseif($proporsiDiskonMinimal > 0)
                            <small class="text-muted d-block mt-1">Diskon Minimal</small>
                            @endif
                        </div>
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="font-weight-bold">Rp {{ number_format($subtotalSetelahDiskon, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-6 offset-6">
                @php
                // Hitung total harga asli (sebelum diskon)
                $totalHargaAsli = 0;
                foreach($detilPenjualan as $item) {
                $totalHargaAsli += ($item->harga_produk * $item->jumlah);
                }
                $totalDiskonItem = $totalHargaAsli - $penjualan->subtotal;
                @endphp
                <table class="table table-sm">
                    @if($totalDiskonItem > 0)
                    <tr>
                        <td>Sub Total (Harga Asli):</td>
                        <td class="text-right">Rp {{ number_format($totalHargaAsli, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="table-warning">
                        <td>
                            <i class="fas fa-tag mr-1"></i>
                            Diskon Item:
                        </td>
                        <td class="text-right">
                            <span class="text-warning">- Rp {{ number_format($totalDiskonItem, 0, ',', '.') }}</span>
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td>Sub Total:</td>
                        <td class="text-right">Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Pajak PPN (10%):</td>
                        <td class="text-right">Rp {{ number_format($penjualan->pajak, 0, ',', '.') }}</td>
                    </tr>

                    {{-- Diskon Transaksi jika ada --}}
                    @if($penjualan->diskon_nominal > 0)
                    <tr class="table-success">
                        <td>
                            <strong>
                                <i class="fas fa-tag mr-1"></i>
                                Diskon Transaksi
                                @if($penjualan->diskon_persen > 0)
                                ({{ $penjualan->diskon_persen }}%)
                                @endif
                            </strong>
                        </td>
                        <td class="text-right">
                            <strong class="text-success">- Rp {{ number_format($penjualan->diskon_nominal, 0, ',', '.') }}</strong>
                        </td>
                    </tr>
                    @endif
                    <tr class="table-primary">
                        <td><strong>Total Bayar:</strong></td>
                        <td class="text-right"><strong>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <td>Cash:</td>
                        <td class="text-right">Rp {{ number_format($penjualan->tunai, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="table-info">
                        <td><strong>Kembalian:</strong></td>
                        <td class="text-right"><strong>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>

        @if($penjualan->diskon_nominal > 0)
        <div class="alert alert-success mt-3">
            <div class="row align-items-center">
                <div class="col-auto">
                    <i class="fas fa-tag fa-2x"></i>
                </div>
                <div class="col">
                    <h6 class="mb-1">
                        <strong>Selamat! Anda mendapat diskon!</strong>
                    </h6>
                    <p class="mb-0">
                        {{ $penjualan->diskon->nama ?? 'Diskon Otomatis' }}
                        - Hemat Rp {{ number_format($penjualan->diskon_nominal, 0, ',', '.') }}
                        @if($penjualan->diskon_persen > 0)
                        ({{ $penjualan->diskon_persen }}%)
                        @endif
                    </p>
                    @if($penjualan->diskon->deskripsi)
                    <small class="text-muted">{{ $penjualan->diskon->deskripsi }}</small>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Keterangan Diskon Tambahan --}}
        @if($penjualan->diskon_nominal > 0)
        <div class="row mt-3">
            <div class="col-12">
                <div class="card card-success card-outline">
                    <div class="card-header">
                        <h5 class="card-title">
                            <i class="fas fa-info-circle mr-2"></i>
                            Informasi Diskon
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td><strong>Nama Diskon:</strong></td>
                                        <td>{{ $penjualan->diskon->nama ?? 'Diskon Otomatis' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tipe Diskon:</strong></td>
                                        <td>
                                            @if($penjualan->diskon_persen > 0)
                                            <span class="badge badge-info">Persentase ({{ $penjualan->diskon_persen }}%)</span>
                                            @else
                                            <span class="badge badge-warning">Nominal Tetap</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td><strong>Nilai Diskon:</strong></td>
                                        <td class="text-success">
                                            <strong>Rp {{ number_format($penjualan->diskon_nominal, 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            <span class="badge badge-success">
                                                <i class="fas fa-check mr-1"></i>Diterapkan
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        @if($penjualan->diskon->deskripsi)
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <p class="mb-0">
                                    <strong>Deskripsi:</strong><br>
                                    <small class="text-muted">{{ $penjualan->diskon->deskripsi }}</small>
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="card-footer form-inline">
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mr-2">
            <i class="fas fa-arrow-left mr-2"></i>Ke Transaksi
        </a>
        @if ($penjualan->status == 'selesai')
        <button type="button" class="btn btn-danger ml-auto mr-2" data-toggle="modal" data-target="#modalBatal">
            <i class="fas fa-ban mr-2"></i>Batalkan
        </button>
        @endif
        <a target="_blank" href="{{ route('transaksi.cetak', ['transaksi' => $penjualan->id]) }}"
            class="btn btn-primary @if ($penjualan->status == 'batal') ml-auto @endif">
            <i class="fas fa-print mr-2"></i> Cetak
        </a>
    </div>
</div>
@endsection

@push('modals')
<div class="modal fade" id="modalBatal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Batalkan Transaksi
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah yakin akan membatalkan transaksi ini?</p>
                <div class="alert alert-warning">
                    <small>
                        <i class="fas fa-info-circle mr-1"></i>
                        Stok produk akan dikembalikan secara otomatis.
                    </small>
                </div>
                <form action="{{ route('transaksi.destroy', ['transaksi' => $penjualan->id]) }}"
                    method="post" style="display: none;" id="formBatal">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Tutup
                </button>
                <button type="button" class="btn btn-danger" id="yesBatal">
                    <i class="fas fa-ban mr-2"></i>Ya, Batalkan!
                </button>
            </div>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
    $(function() {
        $('#yesBatal').click(function() {
            $('#formBatal').submit();
        });
    });
</script>
@endpush