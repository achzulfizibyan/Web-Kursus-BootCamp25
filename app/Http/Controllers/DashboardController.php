<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kursus;
use App\Models\Peserta;
use App\Models\Instruktur;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
{
    // Hitung jumlah entitas
    $totalUsers = User::count();
    $totalInstruktur = Instruktur::count();
    $totalKursus = Kursus::count();
    $totalPeserta = Peserta::count();

    return view('administrator.dashboard.index', compact(
        'totalUsers',
        'totalInstruktur',
        'totalKursus',
        'totalPeserta'
    ));
}

public function data()
{
    // Peserta per kursus
    $perKursus = DB::table('kursuses')
        ->join('peserta_kursuses', 'kursuses.id_kursus', '=', 'peserta_kursuses.kursus_id')
        ->select('kursuses.judul', DB::raw('count(peserta_kursuses.peserta_id) as total'))
        ->groupBy('kursuses.judul')
        ->get();

    // Peserta baru per bulan
    $perBulan = User::select(DB::raw('MONTHNAME(created_at) as bulan'), DB::raw('count(*) as total'))
        ->where('role', 'peserta')
        ->whereYear('created_at', Carbon::now()->year)
        ->groupBy('bulan')
        ->get();

    return response()->json([
        'perKursus' => $perKursus,
        'perBulan' => $perBulan,
    ]);
}




}
