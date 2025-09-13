<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapat;

class RapatController extends Controller
{
    public function index()
    {
        // Statistik jenis rapat
        $rekapJenis = Rapat::select('jenis')
            ->groupBy('jenis')
            ->selectRaw('jenis, COUNT(*) as jumlah')
            ->pluck('jumlah', 'jenis');

        // Statistik seksi rapat (jika dipakai)
        $rekapSeksi = Rapat::select('seksi')
            ->groupBy('seksi')
            ->selectRaw('seksi, COUNT(*) as jumlah')
            ->pluck('jumlah', 'seksi');

        // Data lain untuk dashboard
        $jumlahNotulen = \App\Models\Notulen::count();
        $jumlahUser = \App\Models\User::count();
        $jumlahSeksi = \App\Models\User::whereNotNull('seksi')->distinct()->count('seksi');
        $user = auth()->user();

        return view('dashboard.index', compact(
            'rekapJenis', 'rekapSeksi',
            'jumlahNotulen', 'jumlahUser', 'jumlahSeksi', 'user'
        ));
    }
    
    public function jadwal()
    {
        return view('rapat.jadwal');
    }

    public function jenis()
    {
        return view('rapat.jenis');
    }

    public function statistik()
    {
        $rekapJenis = Rapat::select('jenis')
            ->groupBy('jenis')
            ->selectRaw('jenis, COUNT(*) as jumlah')
            ->pluck('jumlah', 'jenis');

        $rekapSeksi = Rapat::select('seksi')
            ->groupBy('seksi')
            ->selectRaw('seksi, COUNT(*) as jumlah')
            ->pluck('jumlah', 'seksi');

        return view('rapat.statistik', compact('rekapJenis', 'rekapSeksi'));
    }
}