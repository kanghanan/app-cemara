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
        $role = $user->role;
        $seksiId = $user->seksi_id;

        // 🔹 Jumlah Total Notulen (role-aware)
        $jumlahNotulen = Notulen::when($role === 'seksi', function ($q) use ($seksiId) {
            $q->where('seksi_id', $seksiId);
        })->count();

        // 🔹 Jenis Rapat (role-aware)
        $rekapJenis = Notulen::with('jenisRapat')
            ->when($role === 'seksi', fn($q) => $q->where('seksi_id', $seksiId))
            ->selectRaw('jenis_rapat_id, COUNT(*) as total')
            ->groupBy('jenis_rapat_id')
            ->get()
            ->filter(fn($n) => $n->jenisRapat)
            ->mapWithKeys(fn($n) => [$n->jenisRapat->nama => $n->total])
            ->toArray();

        // 🔹 Jumlah Rapat per Seksi (role-aware)
        $rekapJumlahPerSeksi = DB::table('notulens')
            ->join('seksi', 'notulens.seksi_id', '=', 'seksi.id')
            ->select('seksi.nama as label', DB::raw('COUNT(*) as total'))
            ->when($role === 'seksi', fn($q) => $q->where('notulens.seksi_id', $seksiId))
            ->groupBy('label')
            ->orderBy('label')
            ->pluck('total', 'label')
            ->toArray();

        // 🔹 Bulanan & Tahunan
        $rekapBulanan = Notulen::selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as label, COUNT(*) as total")
            ->when($role === 'seksi', fn($q) => $q->where('seksi_id', $seksiId))
            ->groupBy('label')->orderBy('label')->pluck('total', 'label')->toArray();

        $rekapTahunan = Notulen::selectRaw("YEAR(tanggal) as label, COUNT(*) as total")
            ->when($role === 'seksi', fn($q) => $q->where('seksi_id', $seksiId))
            ->groupBy('label')->orderBy('label')->pluck('total', 'label')->toArray();

        // 🔹 Seksi (role-aware)
        $rekapSeksi = DB::table('notulens')
            ->join('seksi', 'notulens.seksi_id', '=', 'seksi.id')
            ->select('seksi.nama as label', DB::raw('COUNT(*) as total'))
            ->when($role === 'seksi', fn($q) => $q->where('notulens.seksi_id', $seksiId))
            ->groupBy('label')->orderBy('label')->pluck('total', 'label')->toArray();

        // 🔹 Status Rapat (role-aware)
        $rapatTerlaksana = Notulen::where('status', 'terlaksana')
            ->when($role === 'seksi', function ($q) use ($seksiId) {
                $q->where(function ($sub) use ($seksiId) {
                    $sub->where('seksi_id', $seksiId)
                        ->orWhereHas('seksi', fn($s) => $s->whereRaw('LOWER(nama) = ?', ['umum']));
                });
            })->count();

        $rapatAkanDatang = Notulen::where('status', 'akan datang')
            ->when($role === 'seksi', function ($q) use ($seksiId) {
                $q->where(function ($sub) use ($seksiId) {
                    $sub->where('seksi_id', $seksiId)
                        ->orWhereHas('seksi', fn($s) => $s->whereRaw('LOWER(nama) = ?', ['umum']));
                });
            })->count();

        return view('rapat.statistik', compact(
            'jumlahNotulen',
            'rekapJenis', 'rekapJumlahPerSeksi',
            'rekapBulanan', 'rekapTahunan', 'rekapSeksi',
            'rapatTerlaksana', 'rapatAkanDatang'
        ));
    }
}
