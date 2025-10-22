@extends('layouts.main', ['title' => 'Laporan'])

@section('title-content')
<i class="fas fa-print mr-2"></i> Laporan
@endsection

@section('content')
<div class="row">
    <!-- Form Laporan Penjualan -->
    <div class="col-lg-6 col-xl-4">
        <form id="formPenjualan" target="_blank" method="GET" action="" class="card card-primary card-outline">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">Laporan Penjualan</h3>
            </div>
            <div class="card-body">
                <!-- Pilih Jenis -->
                <div class="form-group">
                    <label for="jenis_penjualan">Jenis Laporan</label>
                    <select class="form-control" id="jenis_penjualan" name="jenis">
                        <option value="harian">Harian</option>
                        <option value="bulanan">Bulanan</option>
                    </select>
                </div>

                <!-- Input Harian -->
                <div id="penjualan_harian" class="mt-2">
                    <label>Tanggal</label>
                    <input type="date" class="form-control" name="tanggal">
                </div>

                <!-- Input Bulanan -->
                <div id="penjualan_bulanan" class="mt-2 d-none">
                    <div class="form-group row">
                        <div class="col">
                            <label>Bulan</label>
                            @php
                            $pilihan = ['Pilih Bulan:', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            @endphp
                            <select name="bulan" class="form-control">
                                @foreach ($pilihan as $key => $value)
                                <option value="{{ $key ? $key : '' }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label>Tahun</label>
                            <select name="tahun" class="form-control">
                                <option value="">Pilih Tahun:</option>
                                @php
                                $tahun = date('Y');
                                $max = $tahun - 5;
                                @endphp
                                @for ($tahun; $tahun > $max; $tahun--)
                                <option value="{{ $tahun }}">{{ $tahun }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-print mr-2"></i> Cetak
                </button>
            </div>
        </form>
    </div>

    <!-- Form Laporan Laba Rugi -->
    <div class="col-lg-6 col-xl-4">
        <form id="formLabaRugi" target="_blank" method="GET" action="" class="card card-primary card-outline">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">Laporan Laba/Rugi</h3>
            </div>
            <div class="card-body">
                <!-- Pilih Jenis -->
                <div class="form-group">
                    <label for="jenis_laba">Jenis Laporan</label>
                    <select class="form-control" id="jenis_laba" name="jenis">
                        <option value="harian">Harian</option>
                        <option value="bulanan">Bulanan</option>
                    </select>
                </div>

                <!-- Input Harian -->
                <div id="laba_harian" class="mt-2">
                    <label>Tanggal</label>
                    <input type="date" class="form-control" name="tanggal">
                </div>

                <!-- Input Bulanan -->
                <div id="laba_bulanan" class="mt-2 d-none">
                    <div class="form-group row">
                        <div class="col">
                            <label>Bulan</label>
                            <select name="bulan" class="form-control">
                                @php
                                $pilihan = ['Pilih Bulan:', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                @endphp
                                @foreach ($pilihan as $key => $value)
                                <option value="{{ $key ? $key : '' }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label>Tahun</label>
                            <select name="tahun" class="form-control">
                                <option value="">Pilih Tahun:</option>
                                @php
                                $tahun = date('Y');
                                $max = $tahun - 5;
                                @endphp
                                @for ($tahun; $tahun > $max; $tahun--)
                                <option value="{{ $tahun }}">{{ $tahun }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-print mr-2"></i> Cetak
                </button>
            </div>
        </form>
    </div>

    <!-- Form Laporan Pajak -->
    <div class="col-lg-6 col-xl-4">
        <form id="formPajak" target="_blank" method="GET" action="" class="card card-primary card-outline">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">Laporan Pajak</h3>
            </div>
            <div class="card-body">
                <!-- Pilih Jenis Pajak -->
                <div class="form-group">
                    <label for="jenis_pajak">Jenis Laporan</label>
                    <select class="form-control" id="jenis_pajak" name="jenis">
                        <option value="harian">Harian</option>
                        <option value="bulanan">Bulanan</option>
                    </select>
                </div>

                <!-- Input Harian -->
                <div id="pajak_harian" class="mt-2">
                    <label>Tanggal</label>
                    <input type="date" class="form-control" name="tanggal">
                </div>

                <!-- Input Bulanan -->
                <div id="pajak_bulanan" class="mt-2 d-none">
                    <div class="form-group row">
                        <div class="col">
                            <label>Bulan</label>
                            @php
                            $pilihan = ['Pilih Bulan:', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            @endphp
                            <select name="bulan" class="form-control">
                                @foreach ($pilihan as $key => $value)
                                <option value="{{ $key ? $key : '' }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label>Tahun</label>
                            <select name="tahun" class="form-control">
                                <option value="">Pilih Tahun:</option>
                                @php
                                $tahun = date('Y');
                                $max = $tahun - 5;
                                @endphp
                                @for ($tahun; $tahun > $max; $tahun--)
                                <option value="{{ $tahun }}">{{ $tahun }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-print mr-2"></i> Cetak
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const jenisPenjualan = document.getElementById("jenis_penjualan");
    const penjualanHarian = document.getElementById("penjualan_harian");
    const penjualanBulanan = document.getElementById("penjualan_bulanan");
    const formPenjualan = document.getElementById("formPenjualan");

    function updateFormPenjualan() {
        if (jenisPenjualan.value === "harian") {
            penjualanHarian.classList.remove("d-none");
            penjualanBulanan.classList.add("d-none");
            formPenjualan.action = "{{ route('laporan.harian') }}";
        } else {
            penjualanHarian.classList.add("d-none");
            penjualanBulanan.classList.remove("d-none");
            formPenjualan.action = "{{ route('laporan.bulanan') }}";
        }
    }

    jenisPenjualan.addEventListener("change", updateFormPenjualan);
    updateFormPenjualan();
</script>

<script>
    const jenisPajak = document.getElementById("jenis_pajak");
    const pajakHarian = document.getElementById("pajak_harian");
    const pajakBulanan = document.getElementById("pajak_bulanan");
    const formPajak = document.getElementById("formPajak");

    function updateFormPajak() {
        if (jenisPajak.value === "harian") {
            pajakHarian.classList.remove("d-none");
            pajakBulanan.classList.add("d-none");
            formPajak.action = "{{ route('laporan.pajak-harian') }}";
        } else {
            pajakHarian.classList.add("d-none");
            pajakBulanan.classList.remove("d-none");
            formPajak.action = "{{ route('laporan.pajak-bulanan') }}";
        }
    }

    jenisPajak.addEventListener("change", updateFormPajak);
    updateFormPajak();
</script>

<script>
    const jenisLaba = document.getElementById("jenis_laba");
    const labaHarian = document.getElementById("laba_harian");
    const labaBulanan = document.getElementById("laba_bulanan");
    const formLabaRugi = document.getElementById("formLabaRugi");

    function updateFormLaba() {
        if (jenisLaba.value === "harian") {
            labaHarian.classList.remove("d-none");
            labaBulanan.classList.add("d-none");
            formLabaRugi.action = "{{ route('laporan.laba-rugi') }}";
        } else {
            labaHarian.classList.add("d-none");
            labaBulanan.classList.remove("d-none");
            formLabaRugi.action = "{{ route('laporan.laba-rugi') }}";
        }
    }

    jenisLaba.addEventListener("change", updateFormLaba);
    updateFormLaba();
</script>
@endpush