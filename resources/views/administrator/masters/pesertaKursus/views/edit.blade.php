@extends('administrator.layouts.app')

@section('this-page-style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
@endsection

@section('this-page-contain')
    <div class="container-fluid p-0">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Edit <strong>Peserta Kursus</strong></h1>
            <a href="{{ route('master.peserta-kursus.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card flex-fill">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Form Edit Peserta Kursus</h5>
                    </div>

                    <div class="card-body">
                        {{-- Flash Messages --}}
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('master.peserta-kursus.update', $data->id_peserta_kursus) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                {{-- Kursus --}}
                                <div class="col-md-6 mb-3">
                                    <label for="kursus_id" class="form-label">Pilih Kursus</label>
                                    <select name="kursus_id" id="kursus_id"
                                        class="form-select @error('kursus_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Kursus --</option>
                                        @foreach ($kursuses as $kursus)
                                            <option value="{{ $kursus->id_kursus }}"
                                                {{ old('kursus_id', $data->kursus_id) == $kursus->id_kursus ? 'selected' : '' }}>
                                                {{ $kursus->judul }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kursus_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Peserta --}}
                                <div class="col-md-6 mb-3">
                                    <label for="peserta_id" class="form-label">Pilih Peserta</label>
                                    <select name="peserta_id" id="peserta_id"
                                        class="form-select @error('peserta_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Peserta --</option>
                                        @foreach ($pesertas as $peserta)
                                            <option value="{{ $peserta->id_peserta }}"
                                                {{ old('peserta_id', $data->peserta_id) == $peserta->id_peserta ? 'selected' : '' }}>
                                                {{ $peserta->user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('peserta_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status"
                                        class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="active"
                                            {{ old('status', $data->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                                        <option value="inactive"
                                            {{ old('status', $data->status) == 'inactive' ? 'selected' : '' }}>Nonaktif
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Tombol Simpan --}}
                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-primary">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('this-page-scripts')
@endsection
