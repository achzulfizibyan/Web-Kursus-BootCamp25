<?php

namespace App\Http\Controllers\Master;

use App\Models\User;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class PesertaController extends Controller
{
    public function index(){
        $pesertas = Peserta::with('user')->get();
        return view('administrator.masters.peserta.views.index', compact('pesertas'));
    }

    public function create(){
        return view('administrator.masters.peserta.views.create');
    }

    public function store(Request $request)
{
    // 1. Validasi Data
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users,username',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
        'no_telepon' => 'nullable|string|max:20',
        'alamat' => 'nullable|string',
        'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
    ]);

    // 2. Mulai Transaksi Database (Untuk menjamin kedua penyimpanan berhasil atau gagal bersama)
    DB::beginTransaction();

    try {
        // 3. Simpan data ke tabel User
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'peserta', // Tetapkan role 'peserta'
            'status' => 'active',
        ]);

        // 4. Simpan data ke tabel Peserta (menggunakan ID dari User yang baru dibuat)
        Peserta::create([
            'user_id' => $user->id_user, // Mengambil ID dari record User yang baru dibuat
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        // 5. Commit Transaksi (Kedua penyimpanan berhasil)
        DB::commit();

        // 6. Sukses: Redirect ke halaman index dengan pesan sukses
        return redirect()->route('master.peserta.index')->with('success', 'Peserta berhasil ditambahkan.');

    } catch (\Exception $e) {
        // 7. Rollback Transaksi (Salah satu atau kedua penyimpanan gagal)
        DB::rollBack();

        // 8. Gagal: Kembali ke halaman sebelumnya dengan pesan error
        return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
    }
}
public function edit($id){
    $peserta = Peserta::with('user')->findOrFail($id);
    return view('administrator.masters.peserta.views.create', compact('peserta'));
}

    public function update(Request $request, $id)
{
    // 1. Ambil data Peserta berdasarkan ID
    $peserta = Peserta::findOrFail($id);

    // 2. Ambil data User yang terkait dengan Peserta
    // Diasumsikan kolom user_id pada tabel peserta menunjuk ke id_user pada tabel users
    $user = User::where('id_user', $peserta->user_id)->first();

    // 3. Validasi Data
    $request->validate([
        'name' => 'required|string|max:255',
        // Validasi Unique Username, mengabaikan record User saat ini
        'username' => 'required|string|max:255|unique:users,username,' . $user->id_user . ',id_user',
        // Validasi Unique Email, mengabaikan record User saat ini
        'email' => 'required|email|unique:users,email,' . $user->id_user . ',id_user',
        // Password opsional untuk update, tetapi jika diisi harus valid
        'password' => 'nullable|string|min:6|confirmed',
        'no_telepon' => 'nullable|string|max:20',
        'alamat' => 'nullable|string',
        'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
    ]);

    // 4. Mulai Transaksi Database
    DB::beginTransaction();

    try {
        // 5. Update data User
        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            // Periksa jika password diisi, hash password baru, jika tidak, gunakan password lama
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        // 6. Update data Peserta
        $peserta->update([
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        // 7. Commit Transaksi
        DB::commit();

        // 8. Sukses: Redirect ke halaman index dengan pesan sukses
        return redirect()->route('master.peserta.index')->with('success', 'Peserta berhasil diperbarui.');

    } catch (\Exception $e) {
        // 9. Rollback Transaksi
        DB::rollBack();

        // 10. Gagal: Kembali ke halaman sebelumnya dengan pesan error
        return back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
    }
}


    public function destroy($id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->delete();

        return redirect()->route('master.peserta.index')->with('success', 'Kursus berhasil dihapus.');
    }
}