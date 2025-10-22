@extends('layouts.main', ['title' => 'User'])

@section('title-content')
<i class="fas fa-user-tie mr-2"></i>
User
@endsection

@section('content')
{{-- Alert: store --}}
@if (session('store') == 'success')
<x-alert type="success">
    <strong>Berhasil dibuat!</strong> User berhasil dibuat.
</x-alert>
@endif

{{-- Alert: update --}}
@if (session('update') == 'success')
<x-alert type="success">
    <strong>Berhasil diupdate!</strong> User berhasil diupdate.
</x-alert>
@endif

{{-- Alert: destroy --}}
@if (session('destroy') == 'success')
<x-alert type="success">
    <strong>Berhasil dihapus!</strong> User berhasil dihapus.
</x-alert>
@endif

<div class="card card-orange card-outline">
    <div class="card-header form-inline">
        <a href="{{ route('user.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Tambah
        </a>

        <form action="" method="get" class="ml-auto">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                    value="{{ request()->search }}" placeholder="Nama, Username">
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
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $key => $user)
                <tr>
                    <td>{{ $users->firstItem() + $key }}</td>
                    <td>
                        {{ $user->nama }}
                        @if (auth()->id() === $user->id)
                        <span class="badge badge-info">Anda</span>
                        @if ($user->username === 'admin')
                        <span class="badge badge-primary">Admin Utama</span>
                        @endif
                        @endif
                    </td>

                    <td>{{ $user->username }}</td>
                    <td>{{ $user->role }}</td>
                    <td class="text-center">
                        {{-- Tombol Edit --}}
                        <a href="{{ route('user.edit', ['user' => $user->id]) }}"
                            class="btn btn-xs text-success p-0 mr-1">
                            <i class="fas fa-edit"></i>
                        </a>

                        {{-- Tombol Hapus --}}
                        @if(auth()->id() === $user->id)
                        {{-- Tidak bisa hapus akun sendiri --}}
                        <button class="btn btn-xs text-secondary p-0" disabled title="Tidak bisa hapus akun sendiri">
                            <i class="fas fa-lock"></i>
                        </button>
                        @elseif($user->role === 'admin' && auth()->user()->role !== 'admin')
                        {{-- Petugas tidak bisa hapus admin --}}
                        <button class="btn btn-xs text-secondary p-0" disabled title="Petugas tidak bisa hapus admin">
                            <i class="fas fa-lock"></i>
                        </button>
                        @else
                        <button type="button"
                            class="btn btn-xs text-danger p-0 btn-delete"
                            data-toggle="modal"
                            data-target="#modalDelete"
                            data-url="{{ route('user.destroy', ['user' => $user->id]) }}"
                            data-warning="{{ $user->role === 'admin' 
                                                ? '⚠️ PERINGATAN TINGKAT TINGGI!\Anda akan menghapus ADMIN. Tindakan ini bisa memengaruhi seluruh sistem!' 
                                                : 'Apakah Anda yakin ingin menghapus pengguna ini?' }}">
                            <i class="fas fa-trash"></i>
                        </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $users->links('vendor.pagination.bootstrap-4') }}
    </div>
</div>
@endsection

@push('modals')
{{-- Modal Delete --}}
<div class="modal fade" id="modalDelete" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-danger">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Hapus User
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <p id="deleteMessage" class="font-weight-bold text-center text-danger">
                    Apakah yakin akan dihapus?
                </p>
                <form action="?" method="POST" style="display: none;" id="formDelete">
                    @csrf
                    @method('DELETE')
                </form>
            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                <button type="button" class="btn btn-danger" id="yesDelete">
                    <i class="fas fa-trash mr-1"></i> Ya, Hapus!
                </button>
            </div>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
    $(function() {
        $('#modalDelete').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var url = button.data('url');
            var warning = button.data('warning');

            $('#formDelete').attr('action', url);

            // Kalau warning ada emoji peringatan, tampilkan merah
            if (warning && warning.includes('PERINGATAN TINGKAT TINGGI')) {
                $('#deleteMessage').html('<span class="text-danger font-weight-bold">' + warning.replace(/\n/g, '<br>') + '</span>');
            } else {
                $('#deleteMessage').text(warning || 'Apakah yakin akan dihapus?');
            }
        });

        $('#yesDelete').click(function() {
            $('#formDelete').submit();
        });
    });
</script>
@endpush