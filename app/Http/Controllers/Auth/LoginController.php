<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function loginForm(){
        return view("administrator.auth.login");
    }


// ... Pastikan Anda telah meng-import kelas-kelas yang diperlukan,
// termasuk Auth facade dan Request class.
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;


public function login(Request $request)
{
    // 1. Validasi Input Dasar
    $request->validate([
        'login' => ['required'], // Field 'login' bisa berupa email atau username
        'password' => ['required'],
    ]);

    // 2. Tentukan Jenis Login (Email atau Username)
    // Cek apakah input 'login' adalah format email yang valid
    $loginType = filter_var($request->input('login'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    // 3. Siapkan Kredensial
     $credentials = [
        $loginType => $request->input('login'),
        'password' => $request->input('password'),
        'status' => 'active'
    ];


    // 4. Coba Proses Autentikasi (Login)
    if (Auth::attempt($credentials)) {

        // 5. Sukses: Regenerasi sesi dan arahkan ke dashboard
        $request->session()->regenerate();

        // Redirect ke URL yang dimaksudkan pengguna sebelumnya, atau ke '/admin-dashboard' jika tidak ada
        return redirect()->intended('/admin-dashboard');
    }

    // 6. Gagal: Kembali ke halaman login dengan pesan error
    return back()->withErrors([
        'login' => 'Email/Username atau password salah.',
    ])->withInput(); // Menyimpan input yang dimasukkan (kecuali password)
}


// ... Pastikan Anda telah meng-import kelas-kelas yang diperlukan
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;

public function logout(Request $request)
{
    // 1. Log out pengguna
    Auth::logout();

    // 2. Membatalkan (Invalidate) sesi pengguna
    $request->session()->invalidate();

    // 3. Meregenerasi token CSRF
    $request->session()->regenerateToken();

    // 4. Redirect ke halaman utama (home page)
    return redirect('/');
}
}