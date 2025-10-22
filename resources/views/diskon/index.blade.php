@extends('layouts.main', ['title' => 'Diskon'])

@section('title-content')
    <i class="fas fa-tags mr-2"></i> Manajemen Diskon
@endsection

@section('content')
    @if (session('store') == 'success')
        <x-alert type="success">
            <strong>Berhasil dibuat!</strong> Diskon berhasil dibuat.
        </x-alert>
    @endif

    @if (session('update') == 'success')
        <x-alert type="success">
            <strong>Berhasil diperbarui!</strong> Diskon berhasil diperbarui.
        </x-alert>
    @endif

    @if (session('destroy') == 'success')
        <x-alert type="success">
            <strong>Berhasil dihapus!</strong> Diskon berhasil dihapus.
        </x-alert>
    @endif

    @if (session('toggle') == 'success')
        <x-alert type="success">
            <strong>Berhasil!</strong> {{ session('status_message') }}
        </x-alert>
    @endif

    <div class="card card-orange card-outline">
        <div class="card-header form-inline">
            <a href="{{ route('diskon.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i> Tambah Diskon
            </a>
            <form action="?" method="get" class="ml-auto">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama diskon...">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Diskon</th>
                        <th>Tipe</th>
                        <th>Jenis</th>
                        <th>Nilai</th>
                        <th>Syarat</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($diskons as $key => $diskon)
                        <tr>
                            <td>{{ $diskons->firstItem() + $key }}</td>
                            <td>{{ $diskon->nama }}</td>
                            <td>
                                @if($diskon->tipe == 'minimal_belanja')
                                    <span class="badge badge-primary">Minimal Belanja</span>
                                @else
                                    <span class="badge badge-info">Produk Khusus</span>
                                @endif
                            </td>
                            <td>
                                @if($diskon->jenis == 'persen')
                                    <span class="badge badge-success">Persentase</span>
                                @else
                                    <span class="badge badge-warning">Nominal</span>
                                @endif
                            </td>
                            <td>
                                @if($diskon->jenis == 'persen')
                                    {{ $diskon->nilai }}%
                                @else
                                    Rp {{ number_format($diskon->nilai, 0, ',', '.') }}
                                @endif
                            </td>
                            <td>
                                @if($diskon->tipe == 'minimal_belanja')
                                    Min. Rp {{ number_format($diskon->minimal_belanja, 0, ',', '.') }}
                                @else
                                    {{ $diskon->produk->nama_produk ?? 'Produk dihapus' }}
                                @endif
                            </td>
                            <td>
                                @if($diskon->tanggal_mulai || $diskon->tanggal_berakhir)
                                    <small class="text-muted">
                                        @if($diskon->tanggal_mulai)
                                            {{ $diskon->tanggal_mulai->format('d/m/Y H:i') }}
                                        @else
                                            -
                                        @endif
                                        s/d
                                        @if($diskon->tanggal_berakhir)
                                            {{ $diskon->tanggal_berakhir->format('d/m/Y H:i') }}
                                        @else
                                            -
                                        @endif
                                    </small>
                                @else
                                    <span class="badge badge-light">Unlimited</span>
                                @endif
                            </td>
                            <td>
                                <span class="{{ $diskon->status_badge_class }}">{{ $diskon->status_label }}</span>
                            </td>
                            <td class="text-center">
                                <!-- Toggle Status Button -->
                                <button type="button" class="btn btn-xs {{ $diskon->aktif ? 'btn-success' : 'btn-secondary' }}" 
                                        data-toggle="modal" data-target="#modalToggle{{ $diskon->id }}"
                                        title="{{ $diskon->aktif ? 'Nonaktifkan' : 'Aktifkan' }} Diskon">
                                    <i class="fas {{ $diskon->aktif ? 'fa-toggle-off' : 'fa-toggle-on' }}"></i>
                                </button>
                                
                                <!-- Edit Button -->
                                <a href="{{ route('diskon.edit', $diskon->id) }}" class="btn btn-xs btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Delete Button -->
                                <button type="button" class="btn btn-xs btn-danger" data-toggle="modal" 
                                        data-target="#modalHapus{{ $diskon->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $diskons->links('vendor.pagination.bootstrap-4') }}
        </div>
    </div>
@endsection

@push('modals')
{{-- Modal Toggle Status --}}
@foreach ($diskons as $diskon)
<div class="modal fade" id="modalToggle{{ $diskon->id }}" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $diskon->aktif ? 'Nonaktifkan' : 'Aktifkan' }} Diskon</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin {{ $diskon->aktif ? 'menonaktifkan' : 'mengaktifkan' }} diskon <strong>{{ $diskon->nama }}</strong>?</p>
                <form action="{{ route('diskon.toggle', $diskon->id) }}" method="post" 
                      style="display: none;" id="formToggle{{ $diskon->id }}">
                    @csrf
                    @method('PATCH')
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn {{ $diskon->aktif ? 'btn-secondary' : 'btn-success' }}" 
                        onclick="$('#formToggle{{ $diskon->id }}').submit()">
                    Ya, {{ $diskon->aktif ? 'Nonaktifkan' : 'Aktifkan' }}!
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- Modal Delete --}}
@foreach ($diskons as $diskon)
<div class="modal fade" id="modalHapus{{ $diskon->id }}" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Diskon</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus diskon <strong>{{ $diskon->nama }}</strong>?</p>
                <form action="{{ route('diskon.destroy', $diskon->id) }}" method="post" 
                      style="display: none;" id="formHapus{{ $diskon->id }}">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="$('#formHapus{{ $diskon->id }}').submit()">
                    Ya, Hapus!
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endpush