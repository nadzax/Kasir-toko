@extends('layouts.main', ['title' => 'Home'])
@section('title-content')
<i class="fas fa-home mr-2"></i> Home
@endsection

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-gradient-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="text-white mb-0">Selamat Datang, {{ Auth::user()->name ?? 'User' }}!</h2>
                        <p class="text-white-75 mb-0">{{ date('l, d F Y') }}</p>
                    </div>
                    <div class="text-right">
                        <i class="fas fa-chart-line fa-3x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alert Produk Akan Expired Besok -->
@if(isset($expired_besok) && $expired_besok->count() > 0)
    <div class="alert alert-warning mt-3">
        <strong><i class="fas fa-exclamation-triangle"></i> Peringatan!</strong>
        Ada <b>{{ $expired_besok->count() }}</b> produk yang akan expired besok:
        <ul>
            @foreach($expired_besok as $row)
                <li>
                    {{ $row->nama_produk }} 
                    ({{ $row->tanggal_expired }}, stok: {{ $row->jumlah }})
                </li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Statistics Cards -->
<div class="row mb-4">
    @can('admin')
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-danger shadow h-100 py-2 hover-shadow">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total User</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $user->jumlah }}</div>
                        <div class="text-xs text-muted mt-1">
                            <i class="fas fa-user-tie mr-1"></i>Pengguna Terdaftar
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-tie fa-2x text-danger opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('user.index') }}" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-eye mr-1"></i>Lihat Detail
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-warning shadow h-100 py-2 hover-shadow">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Kategori</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kategori->jumlah }}</div>
                        <div class="text-xs text-muted mt-1">
                            <i class="fas fa-list mr-1"></i>Kategori Produk
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-list fa-2x text-warning opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-outline-warning">
                    <i class="fas fa-eye mr-1"></i>Lihat Detail
                </a>
            </div>
        </div>
    </div>
    @endcan

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-primary shadow h-100 py-2 hover-shadow">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pelanggan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pelanggan->jumlah }}</div>
                        <div class="text-xs text-muted mt-1">
                            <i class="fas fa-users mr-1"></i>Pelanggan Aktif
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-primary opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-eye mr-1"></i>Lihat Detail
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-success shadow h-100 py-2 hover-shadow">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Produk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $produk->jumlah }}</div>
                        <div class="text-xs text-muted mt-1">
                            <i class="fas fa-box-open mr-1"></i>Produk Tersedia
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box-open fa-2x text-success opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('produk.index') }}" class="btn btn-sm btn-outline-success">
                    <i class="fas fa-eye mr-1"></i>Lihat Detail
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Alert Section for Expired Products -->
@if($expired['jumlah'] > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-2x mr-3"></i>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-1">Peringatan Produk Kadaluwarsa!</h5>
                    <p class="mb-2">Terdapat <strong>{{ $expired['jumlah'] }}</strong> produk yang akan segera kadaluwarsa atau sudah kadaluwarsa.</p>
                    <a href="{{ route('expired.index') }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-eye mr-1"></i>Lihat Produk Expired
                    </a>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
</div>
@endif

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt mr-2"></i>Aksi Cepat
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-sm-6 mb-2">
                        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary btn-block">
                            <i class="fas fa-user-plus mr-2"></i>Tambah Pelanggan
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-2">
                        <a href="{{ route('produk.create') }}" class="btn btn-success btn-block">
                            <i class="fas fa-plus mr-2"></i>Tambah Produk
                        </a>
                    </div>
                    @can('admin')
                    <div class="col-md-3 col-sm-6 mb-2">
                        <a href="{{ route('kategori.create') }}" class="btn btn-warning btn-block">
                            <i class="fas fa-tags mr-2"></i>Tambah Kategori
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-2">
                        <a href="{{ route('user.create') }}" class="btn btn-info btn-block">
                            <i class="fas fa-user-cog mr-2"></i>Tambah User
                        </a>
                    </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart Section -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-area mr-2"></i>Grafik {{ $cart['label'] }}
                </h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                        <a class="dropdown-item" href="#" onclick="refreshChart()">
                            <i class="fas fa-sync mr-2"></i>Refresh Data
                        </a>
                        <a class="dropdown-item" href="#" onclick="exportChart()">
                            <i class="fas fa-download mr-2"></i>Export Chart
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <canvas id="myChart" style="height: 400px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart Produk Laris -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between">
                <h6 class="m-0 font-weight-bold text-success">
                    <i class="fas fa-chart-pie mr-2"></i>Produk Telah Terjual
                </h6>
            </div>
            <div class="card-body">
                {{-- Filter --}}
                <form action="{{ route('home') }}" method="GET" class="row g-3 mb-3">
                    <div class="col-auto">
                        <select name="filter" class="form-select" onchange="this.form.submit()">
                            <option value="daily" {{ $filterType == 'daily' ? 'selected' : '' }}>Harian</option>
                            <option value="monthly" {{ $filterType == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                            <option value="yearly" {{ $filterType == 'yearly' ? 'selected' : '' }}>Tahunan</option>
                        </select>
                    </div>
                    @if ($filterType == 'daily')
                        <div class="col-auto">
                            <input type="date" name="date" value="{{ $date }}" class="form-control" onchange="this.form.submit()">
                        </div>
                    @elseif ($filterType == 'monthly')
                        <div class="col-auto">
                            <input type="month" name="monthyear" value="{{ $year }}-{{ str_pad($month, 2, '0', STR_PAD_LEFT) }}" class="form-control" onchange="this.form.submit()">
                        </div>
                    @elseif ($filterType == 'yearly')
                        <div class="col-auto">
                            <input type="number" name="year" value="{{ $year }}" min="2000" max="{{ date('Y') }}" class="form-control" onchange="this.form.submit()">
                        </div>
                    @endif
                </form>

                <div class="row">
                    <div class="col-md-6">
                        <canvas id="produkChart" style="height:300px;"></canvas>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produk_chart['detail'] as $row)
                                <tr>
                                    <td>{{ $row->kode_produk }}</td>
                                    <td>{{ $row->nama }}</td>
                                    <td>{{ $row->kategori }}</td>
                                    <td>{{ $row->total_terjual }}</td>
                                </tr>
                                @endforeach
                                @if ($produk_chart['detail']->isEmpty())
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada data</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Table Produk Tidak Terjual -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between">
                <h6 class="m-0 font-weight-bold text-danger">
                    <i class="fas fa-box-open mr-2"></i>Produk Belum Terjual
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produk_tidak_terjual as $row)
                        <tr>
                            <td>{{ $row->kode_produk }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>{{ $row->kategori }}</td>
                            <td>{{ $row->total_terjual }}</td>
                        </tr>
                        @endforeach
                        @if ($produk_tidak_terjual->isEmpty())
                        <tr>
                            <td colspan="4" class="text-center">Semua produk ada yang terjual</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .hover-shadow:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }
    .opacity-75 { opacity: 0.75; }
    .text-white-75 { color: rgba(255, 255, 255, 0.75) !important; }
    .card { transition: all 0.3s ease; border-radius: 10px; }
    .bg-gradient-primary { background: linear-gradient(45deg, #4e73df, #224abe); }
    .border-left-primary { border-left: 0.25rem solid #4e73df !important; }
    .border-left-success { border-left: 0.25rem solid #1cc88a !important; }
    .border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
    .border-left-danger { border-left: 0.25rem solid #e74a3b !important; }
    .alert { border-radius: 10px; }
</style>
@endpush

@push('scripts')
<script>
    var ctx = document.getElementById('myChart').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= $cart['labels'] ?>,
            datasets: [{
                label: "{{ $cart['label'] }}",
                data: <?= $cart['data'] ?>,
                borderWidth: 3,
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#4e73df',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: true, position: 'top' } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#e3e6f0' },
                    ticks: { color: '#858796' }
                },
                x: {
                    grid: { color: '#e3e6f0' },
                    ticks: { color: '#858796' }
                }
            },
            interaction: { intersect: false, mode: 'index' }
        }
    });

    function refreshChart() { location.reload(); }
    function exportChart() {
        var url = myChart.toBase64Image();
        var a = document.createElement('a');
        a.href = url;
        a.download = 'chart-data.png';
        a.click();
    }
</script>

<script>
    var ctxProduk = document.getElementById('produkChart').getContext('2d');
    var produkChart = new Chart(ctxProduk, {
        type: 'doughnut',
        data: {
            labels: {!! $produk_chart['labels'] !!},
            datasets: [{
                data: {!! $produk_chart['data'] !!},
                backgroundColor: [
                    '#4e73df', '#1cc88a', '#36b9cc',
                    '#f6c23e', '#e74a3b', '#858796',
                    '#20c997', '#6610f2', '#178ea0ff',
                    '#067b21ff', '#bfd14bff', '#cc36c0ff',
                    '#462e10ff', '#fc0000ff', '#b8a3e4ff'
                ],
                borderWidth: 1
            }],
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
</script>
@endpush
