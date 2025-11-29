@extends('administrator.layouts.app')

@section('this-page-style')
@endsection

@section('this-page-contain')
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3">Master <strong>Instruktur</strong></h1>
        <div class="row">
            <div class="col-12">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Data Instruktur</h5>
                        <a href="{{ route('master.instruktur.create') }}" class="btn btn-primary">
                            + Tambah Instruktur
                        </a>
                    </div>

                    {{-- 📋 Tabel Responsive --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Bidang Keahlian</th>
                                    <th>No. Telepon</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Aksi</th> {{-- Pindah ke akhir --}}
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($instrukturs as $i => $instruktur)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $instruktur->user->name ?? '-' }}</td>
                                        <td>{{ $instruktur->keahlian->nama_keahlian ?? '-' }}</td>
                                        <td>{{ $instruktur->no_telepon ?? '-' }}</td>
                                        <td>{{ ucfirst($instruktur->jenis_kelamin) ?? '-' }}</td>
                                        <td>
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('master.instruktur.edit', $instruktur->id_instruktur) }}"
                                                class="btn btn-sm btn-warning">Edit</a>

                                            {{-- Tombol Hapus --}}
                                            <form
                                                action="{{ route('master.instruktur.destroy', $instruktur->id_instruktur) }}"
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
                                        <td colspan="6" class="text-center">Belum ada data instruktur.</td>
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
