@extends('administrator.layouts.app')

@section('this-page-style')
@endsection

@section('this-page-contain')
    <div class="container-fluid p-0">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">
                Master <strong>Peserta</strong> -
                {{ isset($peserta) ? 'Edit' : 'Tambah' }} Data
            </h1>

            <a href="{{ route('master.peserta.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card flex-fill">

                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            {{ isset($peserta) ? 'Edit Data Peserta' : 'Tambah Peserta Baru' }}
                        </h5>
                    </div>

                    <div class="card-body">

                        {{-- FORM --}}
                        <form
                            action="{{ isset($peserta) ? route('master.peserta.store', $peserta->id_peserta) : route('master.peserta.store') }}"
                            method="POST">

                            @csrf

                            @if (isset($peserta))
                                @method('PUT')
                            @endif

                            <div class="row">

                                {{-- KIRI --}}
                                <div class="col-md-6">

                                    {{-- Nama --}}
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $peserta->user->name ?? '') }}" required>
                                    </div>

                                    {{-- Username --}}
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" class="form-control"
                                            value="{{ old('username', $peserta->user->username ?? '') }}" required>
                                    </div>

                                    {{-- Email --}}
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control"
                                            value="{{ old('email', $peserta->user->email ?? '') }}" required>
                                    </div>

                                    {{-- Password --}}
                                    <div class="mb-3">
                                        <label class="form-label">
                                            Password
                                            @if (isset($peserta))
                                                <small class="text-muted">(kosongkan jika tidak diganti)</small>
                                            @endif
                                        </label>

                                        <input type="password" name="password" class="form-control"
                                            @if (!isset($peserta)) required @endif>
                                    </div>

                                    {{-- Konfirmasi Password --}}
                                    <div class="mb-3">
                                        <label class="form-label">Konfirmasi Password</label>
                                        <input type="password" name="password_confirmation" class="form-control"
                                            @if (!isset($peserta)) required @endif>
                                    </div>

                                </div>

                                {{-- KANAN --}}
                                <div class="col-md-6">

                                    {{-- No Telepon --}}
                                    <div class="mb-3">
                                        <label class="form-label">No. Telepon</label>
                                        <input type="text" name="no_telepon" class="form-control"
                                            value="{{ old('no_telepon', $peserta->no_telepon ?? '') }}">
                                    </div>

                                    {{-- Alamat --}}
                                    <div class="mb-3">
                                        <label class="form-label">Alamat</label>
                                        <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $peserta->alamat ?? '') }}</textarea>
                                    </div>

                                    {{-- Jenis Kelamin --}}
                                    <div class="mb-3">
                                        <label class="form-label">Jenis Kelamin</label>
                                        <select name="jenis_kelamin" class="form-select">
                                            <option value="">-- Pilih --</option>
                                            <option value="laki-laki"
                                                {{ old('jenis_kelamin', $peserta->jenis_kelamin ?? '') == 'laki-laki' ? 'selected' : '' }}>
                                                Laki-laki
                                            </option>
                                            <option value="perempuan"
                                                {{ old('jenis_kelamin', $peserta->jenis_kelamin ?? '') == 'perempuan' ? 'selected' : '' }}>
                                                Perempuan
                                            </option>
                                        </select>
                                    </div>

                                </div>

                            </div>

                            {{-- SUBMIT --}}
                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-primary">
                                    {{ isset($peserta) ? 'Update' : 'Simpan' }}
                                </button>
                            </div>

                        </form>
                        {{-- END FORM --}}

                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection

@section('this-page-scripts')
@endsection
