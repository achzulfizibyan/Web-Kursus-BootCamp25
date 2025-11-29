@extends('administrator.layouts.app')

@section('this-page-style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
@endsection

@section('this-page-contain')
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3">Master <strong>Peserta Kursus</strong></h1>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Filter --}}
        <form method="GET" action="{{ route('master.peserta-kursus.index') }}" class="mb-3 row g-2 align-items-end">
            <div class="col-md-4">
                <label for="kursus_id" class="form-label">Filter Kursus</label>
                <select name="kursus_id" id="kursus_id" class="form-control">
                    <option value="">-- Semua Kursus --</option>
                    @foreach ($kursuses as $kursus)
                        <option value="{{ $kursus->id_kursus }}"
                            {{ request('kursus_id') == $kursus->id_kursus ? 'selected' : '' }}>
                            {{ $kursus->judul }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="status" class="form-label">Filter Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="">-- Semua Status --</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>

            <div class="col-md-3 text-end">
                <a href="{{ route('master.peserta-kursus.create') }}" class="btn btn-success w-100">
                    + Tambah Peserta Kursus
                </a>
            </div>
        </form>

        {{-- 📋 Tabel Data --}}
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Aksi</th>
                            <th>Kursus</th>
                            <th>Peserta</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data as $i => $item)
                            <tr>
                                <td>{{ $i + 1 }}</td>

                                <td class="d-flex gap-1">
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('master.peserta-kursus.edit', $item->id) }}"
                                        class="btn btn-sm btn-warning mr-1">
                                        Edit
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('master.peserta-kursus.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>

                                <td>{{ $item->judul }}</td>
                                <td>{{ $item->nama_peserta }}</td>

                                <td>
                                    <span class="badge bg-{{ $item->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data peserta kursus.</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>
@endsection

@section('this-page-scripts')
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js"
        integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"
        integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous">
    </script>
@endsection
