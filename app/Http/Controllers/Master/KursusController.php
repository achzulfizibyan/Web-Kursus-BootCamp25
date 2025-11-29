<?php

namespace App\Http\Controllers\Master;

use App\Models\Kursus;
use App\Models\Instruktur;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class KursusController extends Controller
{
    public function index(){
        $kursus = Kursus::with('instruktur.user')->get();
        return view("administrator.masters.kursus.views.index", compact("kursus"));
    }

    public function create()
    {
        // Ambil daftar instruktur untuk dropdown
        $instrukturs = Instruktur::with('user')->get();
        return view("administrator.masters.kursus.views.create", compact("instrukturs"));
    }

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\File; // Jika menggunakan helper File::exists/mkdir
// use App\Models\Kursus;
// use Illuminate\Support\Str; // Untuk Str::slug()

public function store(Request $request)
{
    // 1. Validasi Data, termasuk Validasi Gambar
    $request->validate([
        'instruktur_id' => 'required|exists:instrukturs,id_instruktur',
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'durasi' => 'required|integer|min:1',
        'hari' => 'required|string|max:50',
        // Validasi File Gambar: harus diisi, berupa gambar, dan max 3072KB (3MB)
        'gambar' => 'required|image|max:3072',
    ]);

    try {
        // --- PROSES UPLOAD FILE ---

        // Ambil file dari request
        $file = $request->file('gambar');

        // Buat slug dari judul untuk digunakan sebagai bagian dari nama file
        $judulSlug = Str::slug($request->judul);

        // Buat nama file unik: [slug]-[timestamp].[ext]
        $filename = $judulSlug . '.' . $file->getClientOriginalExtension();

        // Tentukan path tujuan penyimpanan (misalnya: public/uploads/kursus/)
        $path = public_path('uploads/kursus');

        // Pastikan folder tujuan ada, jika belum, buat folder tersebut
        if (!file_exists($path)) { // Menggunakan file_exists() karena if_file_exists() pada gambar mungkin typo atau helper kustom
            mkdir($path, 0777, true);
        }

        // Pindahkan file ke folder tujuan
        $file->move($path, $filename);

        // --- PENYIMPANAN DATA KE DATABASE ---

        Kursus::create([
            'instruktur_id' => $request->instruktur_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'durasi' => $request->durasi,
            'hari' => $request->hari,
            // Simpan path relatif ke database
            'gambar' => 'uploads/kursus/' . $filename,
        ]);

        // Sukses: Redirect ke halaman index dengan pesan sukses
        return redirect()->route('master.kursus.index')->with('success', 'Kursus berhasil ditambahkan.');

    } catch (\Exception $e) {
        // Gagal: Kembali ke halaman sebelumnya dengan pesan error
        return back()->with('error', 'Gagal menyimpan kursus: ' . $e->getMessage());
    }
}

public function edit($id)
{
    // 1. Ambil data Kursus berdasarkan ID
    // Gunakan findOrFail untuk mengembalikan 404 jika ID tidak ditemukan
    $kursus = Kursus::findOrFail($id);

    // 2. Ambil daftar Instruktur
    // Metode ::with('user')->get() menunjukkan bahwa model Instruktur
    // memiliki relasi 'user' yang ingin dimuat bersamaan (eager loading).
    $instrukturs = Instruktur::with('user')->get();

    // 3. Tampilkan view 'edit' dan kirimkan data yang sudah diambil
    return view('administrator.masters.kursus.views.edit', compact('kursus', 'instrukturs'));
}


// ... Pastikan Anda telah meng-import kelas-kelas yang diperlukan
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Str;
// use App\Models\Kursus;

public function update(Request $request, $id)
{
    // 1. Ambil data Kursus yang akan diperbarui
    $kursus = Kursus::findOrFail($id);

    // 2. Validasi Data
    $request->validate([
        'instruktur_id' => 'required|exists:instrukturs,id_instruktur',
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'durasi' => 'required|integer|min:1',
        'hari' => 'required|string|max:50',
        // Gambar tidak wajib diisi untuk update ('nullable'), tetapi jika diisi, harus valid.
        'gambar' => 'nullable|image|max:3072',
    ]);

    try {
        // 3. Siapkan data yang akan diupdate (kecuali gambar)
        $data = [
            'instruktur_id' => $request->instruktur_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'durasi' => $request->durasi,
            'hari' => $request->hari,
        ];

        // 4. Cek apakah ada file gambar baru yang diunggah
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $judulSlug = Str::slug($request->judul);

            // Buat nama file unik (di sini menggunakan slug)
            $filename = $judulSlug . '.' . $file->getClientOriginalExtension();
            $path = public_path('uploads/kursus');

            // Pastikan folder ada
            if (!file_exists($path)) { // Menggunakan file_exists()
                mkdir($path, 0777, true);
            }

            // --- Hapus gambar lama jika ada ---
            if ($kursus->gambar && file_exists(public_path($kursus->gambar))) {
                // Hapus file fisik gambar lama
                unlink(public_path($kursus->gambar));
            }

            // Pindahkan file baru
            $file->move($path, $filename);

            // Tambahkan path file baru ke data update
            $data['gambar'] = 'uploads/kursus/' . $filename;
        }

        // 5. Lakukan pembaruan data
        $kursus->update($data);

        // 6. Sukses: Redirect
        return redirect()->route('master.kursus.index')->with('success', 'Kursus berhasil diperbarui.');

    } catch (\Exception $e) {
        // 7. Gagal: Kembali dengan pesan error
        return back()->with('error', 'Gagal memperbarui kursus: ' . $e->getMessage());
    }
}
    public function destroy($id)
{
    $kursus = Kursus::findOrFail($id);

    // Hapus file gambar jika ada
    if ($kursus->gambar && file_exists(public_path($kursus->gambar))) {
        unlink(public_path($kursus->gambar));
    }

    // Hapus data di database
    $kursus->delete();

    return redirect()->route('master.kursus.index')->with('success', 'Kursus berhasil dihapus.');
}

public function getKursus()
{
    // $kursus = DB::table('kursuses')
    //     ->join('instrukturs', 'kursuses.instruktur_id', '=', 'instrukturs.id_instruktur')
    //     ->join('users', 'instrukturs.user_id', '=', 'users.id_user')
    //     ->select(
    //         'kursuses.id_kursus',
    //         'kursuses.judul',
    //         'kursuses.deskripsi',
    //         'kursuses.hari',
    //         'kursuses.durasi',
    //         'kursuses.gambar',
    //         'users.name as nama_instruktur',
    //         'instrukturs.bidang_keahlian'
    //     )
    //     ->get();

    $kursus = DB::table('kursuses')
    ->join('instrukturs', 'kursuses.instruktur_id', '=', 'instrukturs.id_instruktur')
    ->join('users', 'instrukturs.user_id', '=', 'users.id_user')
    ->leftJoin('keahlians', 'instrukturs.keahlian_id', '=', 'keahlians.id')
    ->select(
        'kursuses.id_kursus',
        'kursuses.judul',
        'kursuses.deskripsi',
        'kursuses.hari',
        'kursuses.durasi',
        'kursuses.gambar',
        'users.name as nama_instruktur',
        'instrukturs.bidang_keahlian'
    )
    ->get();


    // Tambahkan fallback gambar jika kosong
    foreach ($kursus as $item) {
        $item->gambar = $item->gambar ?: "https://placehold.co/200x250?text=" . urlencode($item->judul);
    }

    return response()->json($kursus);
}

}