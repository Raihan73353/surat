<?php

namespace App\Http\Controllers;

use App\Models\surat_keluar;
use App\Models\User;
use App\Models\Surat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalSuratMasuk = Surat::count();
        $totalSuratKeluar = surat_keluar::count();

        // Ambil 5 surat terakhir
        $suratMasukBaru = Surat::latest()->take(5)->get();
        $suratKeluarBaru = surat_keluar::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalUsers',
            'totalSuratMasuk',
            'totalSuratKeluar',
            'suratMasukBaru',
            'suratKeluarBaru'
        ));
    }
}
