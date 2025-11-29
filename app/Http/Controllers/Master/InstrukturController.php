<?php

namespace App\Http\Controllers\Master;

use App\Models\User;
use App\Models\Keahlian;
use App\Models\Instruktur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class InstrukturController extends Controller
{
    public function index()
    {
        $instrukturs = Instruktur::with('user', 'keahlian')->get();

        return view('administrator.masters.instruktur.views.index', compact('instrukturs'));
    }

    public function create(){
        $keahlian = \App\Models\Keahlian::all();
        return view('administrator.masters.instruktur.views.create', compact('keahlian'));
    }

    /**
     * Simpan data instruktur baru.
     */
    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'keahlian_id' => 'nullable|exists:keahlians,id',
            'no_telepon' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'instruktur',
                'status' => 'active',
            ]);

            Instruktur::create([
                'user_id' => $user->id_user,
                'keahlian_id' => $request->keahlian_id,
                'no_telepon' => $request->no_telepon,
                'jenis_kelamin' => $request->jenis_kelamin,
            ]);

            DB::commit();
                return redirect()->route('master.instruktur.index')->with('success', 'Instruktur berhasil ditambahkan.');
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', $e->getMessage());
            }
        }

        // public function edit($id){
        //     $instruktur = Instruktur::with('user', 'keahlian')->findOrFail($id);
        //     $keahlian =\App\Models\Keahlian::all();
        //     return view('administrator.masters.instruktur.views.edit', compact('instruktur', 'keahlian'));
        // }

        public function edit($id)
{
    $instruktur = Instruktur::findOrFail($id);
    $keahlians = Keahlian::all(); // ambil semua keahlian

    return view('administrator.masters.instruktur.views.edit', compact('instruktur', 'keahlians'));
}







        public function update(Request $request, $id)
{
    $instruktur = Instruktur::with('user')->findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'username' => "required|string|max:255|unique:users,username,{$instruktur->user->id_user},id_user",
        'email' => "required|email|unique:users,email,{$instruktur->user->id_user},id_user",
        'password' => 'nullable|string|min:6|confirmed',
        'keahlian_id' => 'nullable|exists:keahlians,id',
        'no_telepon' => 'nullable|string|max:20',
        'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
    ]);

    DB::beginTransaction();
    try {
        // update user
        $userData = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
        ];
        if($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        $instruktur->user->update($userData);

        // update instruktur
        $instruktur->update([
            'keahlian_id' => $request->keahlian_id,
            'no_telepon' => $request->no_telepon,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        DB::commit();
        return redirect()->route('master.instruktur.index')->with('success', 'Instruktur berhasil diperbarui.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}

public function destroy($id)
{
    DB::beginTransaction();

    try {
        $instruktur = Instruktur::with('user')->findOrFail($id);

        // Hapus user terkait
        $instruktur->user->delete();

        // Hapus instruktur
        $instruktur->delete();

        DB::commit();
        return redirect()->route('master.instruktur.index')->with('success', 'Instruktur berhasil dihapus.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Gagal menghapus instruktur: ' . $e->getMessage());
    }
}



}