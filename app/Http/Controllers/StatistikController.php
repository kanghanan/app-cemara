<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Notulen;
use App\Models\Jadwal;

class StatistikController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // 🔹 Jenis Rapat
        $rekapJenis = Notulen::with('jenisRapat')
            ->selectRaw('jenis_rapat_id, COUNT(*) as total')
            ->groupBy('jenis_rapat_id')
            ->get()
            ->filter(fn($n) => $n->jenisRapat)
            ->mapWithKeys(fn($n) => [$n->jenisRapat->nama => $n->total])
            ->toArray();

        // 🔹 Bulanan & Tahunan
        $rekapBulanan = Notulen::selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as label, COUNT(*) as total")
            ->groupBy('label')->orderBy('label')->pluck('total', 'label')->toArray();

        $rekapTahunan = Notulen::selectRaw("YEAR(tanggal) as label, COUNT(*) as total")
            ->groupBy('label')->orderBy('label')->pluck('total', 'label')->toArray();

        // 🔹 Seksi (role-aware)
        $rekapSeksi = DB::table('notulens')
            ->join('seksi', 'notulens.seksi_id', '=', 'seksi.id')
            ->select('seksi.nama as label', DB::raw('COUNT(*) as total'))
            ->when($user->role === 'seksi', fn($q) => $q->where('notulens.seksi_id', $user->seksi_id))
            ->groupBy('label')->orderBy('label')->pluck('total', 'label')->toArray();

        // 🔹 Status Rapat
        $rapatTerlaksana = Jadwal::whereDate('tanggal', '<=', now())->count()
                           + Notulen::whereNotNull('tanggal')->count();

        $rapatAkanDatang = Jadwal::whereDate('tanggal', '>', now())->count();

        return view('rapat.statistik', compact(
            'rekapJenis', 'rekapBulanan', 'rekapTahunan', 'rekapSeksi',
            'rapatTerlaksana', 'rapatAkanDatang'
        ));
    }
}
