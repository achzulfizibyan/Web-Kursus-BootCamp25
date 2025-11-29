@extends('administrator.layouts.app')

@section('this-page-style')
@endsection

@section('this-page-contain')
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3">Master <strong>Peserta</strong></h1>

        <div class="row">
            <div class="col-12">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Data Peserta</h5>
                        <a href="{{ route('master.peserta.create') }}" class="btn btn-primary">
                            + Tambah Peserta
                        </a>
                    </div>

                    {{-- 📋 Tabel Responsive --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>No. Telepon</th>
                                    <th>Alamat</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Aksi</th> {{-- 🟦 Dipindah ke paling akhir --}}
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pesertas as $i => $peserta)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $peserta->user->name ?? '-' }}</td>
                                        <td>{{ $peserta->no_telepon ?? '-' }}</td>
                                        <td>{{ $peserta->alamat ?? '-' }}</td>
                                        <td>{{ ucfirst($peserta->jenis_kelamin) ?? '-' }}</td>

                                        {{-- 🟦 Aksi dipindah ke paling kanan --}}
                                        <td>
                                            <a href="{{ route('master.peserta.edit', $peserta->id_peserta) }}"
                                                class="btn btn-sm btn-warning">Edit</a>

                                            <form action="{{ route('master.peserta.destroy', $peserta->id_peserta) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data peserta.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('this-page-scripts')
@endsection
