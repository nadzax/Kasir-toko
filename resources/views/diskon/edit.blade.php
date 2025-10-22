@extends('layouts.main', ['title' => 'Edit Diskon'])

@section('title-content')
    <i class="fas fa-edit mr-2"></i> Edit Diskon
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-orange card-outline">
                <form action="{{ route('diskon.update', $diskon->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label>Nama Diskon <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', $diskon->nama) }}" placeholder="Contoh: Diskon Hari Raya">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tipe Diskon <span class="text-danger">*</span></label>
                                    <select name="tipe" id="tipeDiskon" class="form-control @error('tipe') is-invalid @enderror">
                                        <option value="">Pilih Tipe Diskon</option>
                                        <option value="minimal_belanja" 
                                                {{ old('tipe', $diskon->tipe) == 'minimal_belanja' ? 'selected' : '' }}>
                                            Minimal Belanja
                                        </option>
                                        <option value="produk" {{ old('tipe', $diskon->tipe) == 'produk' ? 'selected' : '' }}>
                                            Produk Khusus
                                        </option>
                                    </select>
                                    @error('tipe')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Jenis Diskon <span class="text-danger">*</span></label>
                                    <select name="jenis" id="jenisDiskon" class="form-control @error('jenis') is-invalid @enderror">
                                        <option value="">Pilih Jenis Diskon</option>
                                        <option value="persen" {{ old('jenis', $diskon->jenis) == 'persen' ? 'selected' : '' }}>
                                            Persentase (%)
                                        </option>
                                        <option value="nominal" {{ old('jenis', $diskon->jenis) == 'nominal' ? 'selected' : '' }}>
                                            Nominal (Rp)
                                        </option>
                                    </select>
                                    @error('jenis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label id="labelNilai">Nilai Diskon <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="prefixNilai">Rp</span>
                                </div>
                                <input type="number" name="nilai" step="0.01" 
                                       class="form-control @error('nilai') is-invalid @enderror"
                                       value="{{ old('nilai', $diskon->nilai) }}" placeholder="0">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="suffixNilai" style="display: none;">%</span>
                                </div>
                            </div>
                            @error('nilai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Field untuk minimal belanja -->
                        <div class="form-group" id="fieldMinimalBelanja" style="display: none;">
                            <label>Minimal Belanja <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" name="minimal_belanja" step="0.01"
                                       class="form-control @error('minimal_belanja') is-invalid @enderror"
                                       value="{{ old('minimal_belanja', $diskon->minimal_belanja) }}" placeholder="100000">
                            </div>
                            @error('minimal_belanja')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Field untuk produk -->
                        <div class="form-group" id="fieldProduk" style="display: none;">
                            <label>Pilih Produk <span class="text-danger">*</span></label>
                            <select name="produk_id" class="form-control @error('produk_id') is-invalid @enderror">
                                <option value="">Pilih Produk</option>
                                @foreach($produks as $produk)
                                    <option value="{{ $produk->id }}" 
                                            {{ old('produk_id', $diskon->produk_id) == $produk->id ? 'selected' : '' }}>
                                        {{ $produk->nama_produk }} ({{ $produk->kode_produk }})
                                    </option>
                                @endforeach
                            </select>
                            @error('produk_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Periode Diskon -->
                        <div class="card card-light">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-calendar-alt mr-2"></i> Periode Diskon
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tanggal Mulai</label>
                                            <input type="datetime-local" name="tanggal_mulai" 
                                                   class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                                   value="{{ old('tanggal_mulai', $diskon->tanggal_mulai ? $diskon->tanggal_mulai->format('Y-m-d\TH:i') : '') }}">
                                            @error('tanggal_mulai')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Kosongkan jika berlaku segera</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tanggal Berakhir</label>
                                            <input type="datetime-local" name="tanggal_berakhir" 
                                                   class="form-control @error('tanggal_berakhir') is-invalid @enderror"
                                                   value="{{ old('tanggal_berakhir', $diskon->tanggal_berakhir ? $diskon->tanggal_berakhir->format('Y-m-d\TH:i') : '') }}">
                                            @error('tanggal_berakhir')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Kosongkan jika tidak ada batas waktu</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" 
                                      placeholder="Deskripsi optional...">{{ old('deskripsi', $diskon->deskripsi) }}</textarea>
                        </div>

                        <div class="form-check">
                            <input type="checkbox" name="aktif" id="aktif" class="form-check-input" 
                                   value="1" {{ old('aktif', $diskon->aktif) ? 'checked' : '' }}>
                            <label class="form-check-label" for="aktif">
                                Aktifkan diskon ini
                            </label>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save mr-2"></i> Update Diskon
                        </button>
                        <a href="{{ route('diskon.index') }}" class="btn btn-secondary ml-2">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fas fa-info-circle mr-2"></i> Panduan
                    </h5>
                </div>
                <div class="card-body">
                    <h6><strong>Diskon Minimal Belanja:</strong></h6>
                    <p>Diskon otomatis berlaku ketika total belanja memenuhi syarat minimal yang ditentukan.</p>
                    
                    <h6><strong>Diskon Produk Khusus:</strong></h6>
                    <p>Diskon langsung diterapkan pada produk tertentu saat ditambahkan ke keranjang.</p>
                    
                    <h6><strong>Jenis Diskon:</strong></h6>
                    <ul>
                        <li><strong>Persentase:</strong> Potongan berdasarkan % (maks 100%)</li>
                        <li><strong>Nominal:</strong> Potongan dengan nilai tetap dalam Rupiah</li>
                    </ul>

                    <h6><strong>Periode Diskon:</strong></h6>
                    <ul>
                        <li><strong>Tanggal Mulai:</strong> Kapan diskon mulai berlaku</li>
                        <li><strong>Tanggal Berakhir:</strong> Kapan diskon berakhir</li>
                        <li>Kosongkan kedua field untuk diskon unlimited</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function() {
    // Handle perubahan tipe diskon
    $('#tipeDiskon').change(function() {
        const tipe = $(this).val();
        
        if (tipe === 'minimal_belanja') {
            $('#fieldMinimalBelanja').show();
            $('#fieldProduk').hide();
        } else if (tipe === 'produk') {
            $('#fieldMinimalBelanja').hide();
            $('#fieldProduk').show();
        } else {
            $('#fieldMinimalBelanja, #fieldProduk').hide();
        }
    });

    // Handle perubahan jenis diskon
    $('#jenisDiskon').change(function() {
        const jenis = $(this).val();
        
        if (jenis === 'persen') {
            $('#prefixNilai').hide();
            $('#suffixNilai').show();
            $('#labelNilai').text('Nilai Diskon (%) *');
            $('input[name="nilai"]').attr('max', '100');
        } else if (jenis === 'nominal') {
            $('#prefixNilai').show();
            $('#suffixNilai').hide();
            $('#labelNilai').text('Nilai Diskon (Rp) *');
            $('input[name="nilai"]').removeAttr('max');
        }
    });

    // Trigger change event untuk field yang sudah ada nilai old
    $('#tipeDiskon').trigger('change');
    $('#jenisDiskon').trigger('change');
});
</script>
@endpush