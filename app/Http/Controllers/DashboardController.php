<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notulen;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Total Notulen: role-based
        if (in_array($user->role, ['admin', 'pimpinan', 'sekretaris', 'notulis'])) {
            $jumlahNotulen = Notulen::count();
        } else {
            $jumlahNotulen = Notulen::whereHas('seksi', function ($q) use ($user) {
                $q->where('nama', $user->seksi->nama);
            })->count();
        }

        // Jumlah rapat terlaksana (semua role)
        $jumlahRapatTerlaksana = Notulen::where('status', 'terlaksana')->count();

        // Jumlah rapat mendatang (semua role)
        $jumlahRapatMendatang = Notulen::where('status', 'akan datang')->count();

        // Statistik per seksi dan jenis (hanya untuk role tertentu)
        $rekapSeksi = collect();
        $rekapJenis = collect();

        if (in_array($user->role, ['admin', 'pimpinan', 'sekretaris', 'notulis'])) {
            $rekapSeksi = Notulen::with('seksi')
                ->get()
                ->groupBy(fn($n) => $n->seksi->nama ?? 'Tanpa Seksi')
                ->map(fn($group) => $group->count());

            $rekapJenis = Notulen::with('jenisRapat')
                ->get()
                ->groupBy(fn($n) => $n->jenisRapat->nama ?? 'Tanpa Jenis')
                ->map(fn($group) => $group->count());
        }

        return view('dashboard.index', compact(
            'user',
            'jumlahNotulen',
            'jumlahRapatTerlaksana',
            'jumlahRapatMendatang',
            'rekapSeksi',
            'rekapJenis'
        ));
    }
}
