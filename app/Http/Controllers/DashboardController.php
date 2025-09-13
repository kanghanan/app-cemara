<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapat;
use App\Models\Notulen;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Statistik utama
        $jumlahNotulen = Notulen::count();
        $jumlahUser = User::count();
        $jumlahSeksi = User::whereNotNull('seksi')->distinct()->count('seksi');

        // Statistik Rapat per Seksi
        $rekapSeksi = Rapat::select('seksi')
            ->groupBy('seksi')
            ->selectRaw('seksi, COUNT(*) as jumlah')
            ->pluck('jumlah', 'seksi');

        // Statistik Rapat per Jenis
        $rekapJenis = Rapat::select('jenis')
            ->groupBy('jenis')
            ->selectRaw('jenis, COUNT(*) as jumlah')
            ->pluck('jumlah', 'jenis');

        return view('dashboard.index', compact(
            'user',
            'jumlahNotulen',
            'jumlahUser',
            'jumlahSeksi',
            'rekapSeksi',
            'rekapJenis'
        ));
    }
}