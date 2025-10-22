@extends('layouts.main', ['title' => 'Produk'])

@section('title-content')
<i class="fas fa-box-open mr-2"></i> Produk
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4 col-lg-6">
        <form method="POST" action="{{ route('produk.update', ['produk' => $produk->id]) }}" class="card card-orange card-outline">
            <div class="card-header">
                <h3 class="card-title">Ubah Produk</h3>
            </div>

            <div class="card-body">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        @foreach ($kategoris as $id => $nama)
                        <option value="{{ $id }}" {{ old('kategori_id', $produk->kategori_id) == $id ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="kode_produk">Kode Produk</label>
                    <x-input name="kode_produk" type="text" :value="$produk->kode_produk" />
                </div>

                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <x-input name="nama_produk" type="text" :value="$produk->nama_produk" />
                </div>

                <div class="form-group">
                    <label for="harga_beli">Harga Beli</label>
                    <x-input name="harga_beli" type="text" :value="old('harga_beli', $produk->harga_beli)" />
                    <small class="text-muted">Harga pembelian dari supplier</small>
                </div>

                <div class="form-group">
                    <label for="harga">Harga Jual</label>
                   <x-input name="harga" type="text" :value="old('harga', $produk->harga)" />
                   <small class="text-muted">Harga jual ke pelanggan</small>
                </div>

                @if($produk->harga_beli > 0)
                <div class="alert alert-info">
                    @php
                        $keuntungan = $produk->harga - $produk->harga_beli;
                        $persenKeuntungan = ($keuntungan / $produk->harga_beli) * 100;
                    @endphp
                    <strong>Info Keuntungan Saat Ini:</strong><br>
                    Keuntungan: Rp {{ number_format($keuntungan, 0, ',', '.') }} 
                    ({{ number_format($persenKeuntungan, 1) }}%)
                </div>
                @endif
            </div>

            <div class="card-footer form-inline">
                <button type="submit" class="btn btn-primary">Update Produk</button>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary ml-auto">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection