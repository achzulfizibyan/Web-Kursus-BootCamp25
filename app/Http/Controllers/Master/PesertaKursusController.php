<?php

namespace App\Http\Controllers\Master;

use App\Models\Kursus;
use App\Models\Peserta;
use Illuminate\Http\Request;
use App\Models\PesertaKursus;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PesertaKursusController extends Controller {

    public function index(Request $request)
{
    $query = DB::table('peserta_kursuses')
        ->join('pesertas', 'pesertas.id_peserta', '=', 'peserta_kursuses.peserta_id')
        ->join('users', 'users.id_user', '=', 'pesertas.user_id')
        ->join('kursuses', 'kursuses.id_kursus', '=', 'peserta_kursuses.kursus_id')
        ->select(
    'peserta_kursuses.id_peserta_kursus as id',
    'peserta_kursuses.kursus_id',
    'peserta_kursuses.peserta_id',
    'peserta_kursuses.status',
    'users.name as nama_peserta',
    'kursuses.judul'
);


    // Filter berdasarkan ID Kursus
    if ($request->filled('kursus_id')) {
        $query->where('peserta_kursuses.kursus_id', $request->kursus_id);
    }

    // Filter berdasarkan status
    if ($request->filled('status')) {
        $query->where('peserta_kursuses.status', $request->status);
    }

    $data = $query->get();

    // Untuk dropdown filter
    $kursuses = DB::table('kursuses')->get();

    return view('administrator.masters.pesertaKursus.views.index', compact('data', 'kursuses'));
}

    public function create()
{
    $pesertas = Peserta::with('user')->get();
    $kursuses = Kursus::all();

    return view('administrator.masters.pesertaKursus.views.create', compact('pesertas','kursuses'));
}

public function store(Request $request)
{
    $request->validate([
        'peserta_id' => [
            'required',
            'exists:pesertas,id_peserta',
            Rule::unique('peserta_kursuses')->where(function ($query) use ($request) {
                return $query->where('kursus_id', $request->kursus_id)
                             ->where('peserta_id', $request->peserta_id);
            }),
        ],
        'kursus_id' => 'required|exists:kursuses,id_kursus',
    ], [
        'peserta_id.unique' => 'Peserta sudah terdaftar dalam kursus ini.',
    ]);

    DB::beginTransaction();

    try {
        DB::table('peserta_kursuses')->insert([
            'kursus_id' => $request->kursus_id,
            'peserta_id' => $request->peserta_id,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::commit();

        return redirect()->route('master.peserta-kursus.index')->with('success', 'Peserta berhasil ditambahkan ke kursus.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}


public function edit($id)
{
   $data = DB::table('peserta_kursuses')->where('id_peserta_kursus', $id)->first();

    if (!$data) {
        return back()->with('error', 'Data tidak ditemukan.');
    }

    $pesertas = Peserta::with('user')->get();
    $kursuses = Kursus::all();

    return view('administrator.masters.pesertaKursus.views.edit', compact('data', 'pesertas', 'kursuses'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'peserta_id' => 'required|exists:pesertas,id_peserta',
        'kursus_id' => 'required|exists:kursuses,id_kursus',
        'status'     => 'required|in:active,inactive',
    ]);

    DB::beginTransaction();

    try {
        DB::table('peserta_kursuses')
            ->where('id_peserta_kursus', $id)
            ->update([
                'peserta_id' => $request->peserta_id,
                'kursus_id'  => $request->kursus_id,
                'status'     => $request->status,
                'updated_at' => now(),
            ]);

        DB::commit();

        return redirect()
            ->route('master.peserta-kursus.index')
            ->with('success', 'Data berhasil diperbarui.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

public function destroy($id)
{
    DB::beginTransaction();

    try {
        $deleted = DB::table('peserta_kursuses')
            ->where('id_peserta_kursus', $id)
            ->delete();

        if (!$deleted) {
            return back()->with('error', 'Data tidak ditemukan.');
        }

        DB::commit();

        return redirect()
            ->route('master.peserta-kursus.index')
            ->with('success', 'Data berhasil dihapus.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}



}