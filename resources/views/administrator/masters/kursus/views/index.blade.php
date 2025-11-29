@extends('administrator.layouts.app')

@section('this-page-style')
@endsection

@section('this-page-contain')
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3">Master <strong>Kursus</strong></h1>

        <div class="row">
            <div class="col-12">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Data Kursus</h5>
                        <a href="{{ route('master.kursus.create') }}" class="btn btn-primary">
                            + Tambah Kursus
                        </a>
                    </div>

                    {{-- 📋 Tabel Responsive --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Kursus</th>
                                    <th>Instruktur</th>
                                    <th>Hari</th>
                                    <th>Durasi (jam)</th>
                                    <th>Aksi</th> {{-- 🟦 Dipindah ke kanan --}}
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kursus as $i => $item)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $item->judul }}</td>
                                        <td>{{ $item->instruktur->user->name ?? '-' }}</td>
                                        <td>{{ ucfirst($item->hari) }}</td>
                                        <td>{{ $item->durasi }}</td>

                                        {{-- 🟦 Aksi juga dipindah ke kanan --}}
                                        <td>
                                            <a href="{{ route('master.kursus.edit', $item->id_kursus) }}"
                                                class="btn btn-sm btn-warning">Edit</a>

                                            <form action="{{ route('master.kursus.destroy', $item->id_kursus) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                            </form>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data kursus.</td>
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
