<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Faktur Pembayaran - {{ $penjualan->nomor_transaksi }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }

        .invoice {
            width: 70mm;
            margin: 0 auto;
        }

        table {
            width: 100%;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .left {
            text-align: left;
        }

        hr {
            border: none;
            border-top: 1px solid #8c8b8b;
            margin: 10px 0;
        }

        .diskon {
            color: #8c8b8b;
            font-weight: bold;
        }

        .company-info {
            margin-bottom: 15px;
        }

        .transaction-info {
            margin-bottom: 15px;
        }

        .items-table {
            margin-bottom: 15px;
        }

        .totals-section {
            margin-bottom: 15px;
        }

        .thank-you {
            margin-top: 20px;
        }

        .diskon-badge {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 3px;
            padding: 5px;
            margin: 10px 0;
            text-align: center;
        }

        @media print {
            body {
                padding: 0;
            }
        }
    </style>
</head>

<body onload="javascript:window.print()">
    <div class="invoice">
        <!-- Header Perusahaan -->
        <div class="company-info">
            <h3 class="center">{{ config('app.name') }}</h3>
            <p class="center">
                Jl. Raya Padaherang km.1, Desa Padaherang <br>
                Kec.Padaherang - Kab.Pangandaran <br>
                Telp: (0265) 123456
            </p>
        </div>
        <hr>

        <!-- Info Transaksi -->
        <div class="transaction-info">
            <p>
                <strong>No. Transaksi:</strong> {{ $penjualan->nomor_transaksi }} <br>
                <strong>Tanggal:</strong> {{ date('d/m/Y H:i:s', strtotime($penjualan->tanggal)) }} <br>
                <strong>Pelanggan:</strong> {{ $pelanggan->nama ?? 'Pelanggan' }} <br>
                <strong>Kasir:</strong> {{ $user->nama }}
                @if ($penjualan->status == 'batal')
                <br><strong style="color: red;">STATUS: DIBATALKAN</strong>
                @endif
            </p>
        </div>
        <hr>

        <!-- Daftar Produk -->
        <div class="items-table">
            <table>
                @foreach($detilPenjualan as $row)
                <tr>
                <tr>
                    <td colspan="3">
                        <strong>{{ $row->produk->kode_produk }} - {{ $row->produk->nama_produk ?? '-' }}</strong>
                    </td>
                </tr>

                </tr>
                <tr>
                    <td></td>
                    <td>{{ $row->jumlah }} x {{ number_format($row->harga_asli, 0, ',', '.') }}</td>
                    <td class="right">
                        @php
                        $hargaAsli = ($row->harga_asli ?? (optional($row->produk)->harga ?? $row->harga_produk)) * $row->jumlah;
                        $hargaSetelahDiskon = $row->harga_produk * $row->jumlah;
                        @endphp

                        @if($hargaAsli > $hargaSetelahDiskon)
                        <span style="text-decoration: line-through; color: #888;">
                            {{ number_format($hargaAsli, 0, ',', '.') }}
                        </span>
                        &nbsp;
                        <span style="font-weight: bold; color: #000;">
                            {{ number_format($hargaSetelahDiskon, 0, ',', '.') }}
                        </span>
                        @else
                        {{ number_format($hargaAsli, 0, ',', '.') }}
                        @endif
                    </td>
                </tr>

                @if($row->diskon_per_item > 0)
                <tr>
                    <td colspan="2">Diskon</td>
                    <td class="right">- {{ number_format($row->diskon_per_item, 0, ',', '.') }}</td>
                </tr>
                @endif
                @endforeach


            </table>
        </div>

        {{-- Tambahkan perhitungan subtotal & diskon di sini --}}
        @php
        $subtotal_asli = $detilPenjualan->sum(function($row){
        $harga_asli = $row->harga_asli ?? (optional($row->produk)->harga ?? $row->harga_produk);
        return $harga_asli * $row->jumlah;
        });

        $subtotal_setelah_diskon = $detilPenjualan->sum(function($row){
        return $row->harga_produk * $row->jumlah;
        });

        $total_diskon = $subtotal_asli - $subtotal_setelah_diskon;
        @endphp


        <hr>

        <!-- Perhitungan Total -->
        <div class="totals-section">
            <table>
                <tr>
                    <td>Sub Total:</td>
                    <td class="right">{{ number_format($subtotal_setelah_diskon, 0, ',', '.') }}</td>
                </tr>

                <tr>
                    <td>Pajak PPN (10%):</td>
                    <td class="right">{{ number_format($penjualan->pajak, 0, ',', '.') }}</td>
                </tr>
                @if($total_diskon > 0)
                <tr class="diskon">
                    <td>Total Diskon:</td>
                    <td class="right">- {{ number_format($total_diskon, 0, ',', '.') }}</td>
                </tr>
                @endif

                @if($penjualan->diskon_nominal > 0)
                <tr class="diskon">
                    <td>Diskon Minimal Belanja:</td>
                    <td class="right">- {{ number_format($penjualan->diskon_nominal, 0, ',', '.') }}</td>
                </tr>
                @endif

                <tr style="border-top: 1px solid #000; font-weight: bold;">
                    <td><strong>TOTAL:</strong></td>
                    <td class="right"><strong>{{ number_format($penjualan->total, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <td>Tunai:</td>
                    <td class="right">{{ number_format($penjualan->tunai, 0, ',', '.') }}</td>
                </tr>
                <tr style="font-weight: bold;">
                    <td><strong>Kembalian:</strong></td>
                    <td class="right"><strong>{{ number_format($penjualan->kembalian, 0, ',', '.') }}</strong></td>
                </tr>
            </table>
        </div>



        @if($penjualan->diskon_nominal > 0)
        <div class="diskon-badge">
            <div class="diskon center">
                *** SELAMAT! ANDA MENDAPAT DISKON ***<br>
                {{ $penjualan->diskon->nama ?? 'Diskon Otomatis' }}<br>
                <small>
                    Hemat Rp {{ number_format($penjualan->diskon_nominal, 0, ',', '.') }}
                    @if($penjualan->diskon_persen > 0)
                    ({{ $penjualan->diskon_persen }}%)
                    @endif
                </small>
            </div>
        </div>
        @endif

        <hr>

        <!-- Footer -->
        <div class="thank-you">
            <p class="center">
                <strong>TERIMA KASIH</strong><br>
                Atas kunjungan Anda<br>
                <small>Barang yang sudah dibeli tidak dapat dikembalikan</small>
            </p>
        </div>

        <!-- Info Tambahan -->
        <div class="center" style="margin-top: 15px; font-size: 10px;">
            <p>
                Dicetak pada: {{ date('d/m/Y H:i:s') }}<br>
                Sistem Kasir {{ config('app.name') }}
            </p>
        </div>
    </div>

</body>

</html>