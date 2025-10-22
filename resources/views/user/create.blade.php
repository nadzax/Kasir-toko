@extends('layouts.main', ['title' => 'User'])

@section('title-content')
    <i class="fas fa-user-tie mr-2"></i> User
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-4 col-lg-6">
            <form method="POST" action="{{ route('user.store') }}" class="card card-orange card-outline">
                <div class="card-header">
                    <h3 class="card-title">Buat User Baru</h3>
                </div>

                <div class="card-body">
                    @csrf

                    {{-- Dummy input untuk mencegah autofill browser --}}
                    <input type="text" name="fake_username" autocomplete="username" style="display:none">
                    <input type="password" name="fake_password" autocomplete="new-password" style="display:none">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <x-input name="nama" type="text" :value="''" autocomplete="off" />
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <x-input name="username" type="text" :value="''" autocomplete="new-username" />
                    </div>

                    <div class="form-group">
                        <label>Role / Peran</label>
                        <x-select 
                            name="role"
                            :options="[
                                ['', 'Pilih:'], 
                                ['petugas', 'Petugas'], 
                                ['admin', 'Administrator']
                            ]"
                        />
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <x-input name="password" type="password" :value="''" autocomplete="new-password" />
                    </div>

                    <div class="form-group">
                        <label>Password Konfirmasi</label>
                        <x-input name="password_confirmation" type="password" :value="''" autocomplete="new-password" />
                    </div>
                </div>

                <div class="card-footer form-inline">
                    <button type="submit" class="btn btn-primary">
                        Simpan User
                    </button>
                    <a href="{{ route('user.index') }}" class="btn btn-secondary ml-auto">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
