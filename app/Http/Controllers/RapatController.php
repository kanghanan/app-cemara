<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapat;
use App\Models\JenisRapat;
use App\Models\Notulen;
use App\Models\User;

class RapatController extends Controller
{
    public function index()
    {
        $rekapJenis = Rapat::select('jenis')
            ->groupBy('jenis')
            ->selectRaw('jenis, COUNT(*) as jumlah')
            ->pluck('jumlah', 'jenis');

        $rekapSeksi = Rapat::select('seksi')
            ->groupBy('seksi')
            ->selectRaw('seksi, COUNT(*) as jumlah')
            ->pluck('jumlah', 'seksi');

        $jumlahNotulen = Notulen::count();
        $jumlahUser = User::count();
        $jumlahSeksi = User::whereNotNull('seksi')->distinct()->count('seksi');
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

    public function jenis(Request $request)
    {
        $filter = $request->query('status'); // aktif, terhapus, semua

        switch ($filter) {
            case 'terhapus':
                $jenisRapat = JenisRapat::onlyTrashed()->get();
                break;
            case 'semua':
                $jenisRapat = JenisRapat::withTrashed()->get();
                break;
            default:
                $jenisRapat = JenisRapat::all();
                break;
        }

        return view('rapat.jenis.index', compact('jenisRapat', 'filter'));
    }

    public function createJenis()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk menambah jenis rapat.');
        }

        return view('rapat.jenis.create');
    }

    public function storeJenis(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        JenisRapat::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('rapat.jenis')->with('success', 'Jenis rapat berhasil ditambahkan.');
    }

    public function editJenis($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $jenis = JenisRapat::withTrashed()->findOrFail($id);
        return view('rapat.jenis.edit', compact('jenis'));
    }

    public function updateJenis(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        $jenis = JenisRapat::withTrashed()->findOrFail($id);
        $jenis->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('rapat.jenis')->with('success', 'Jenis rapat berhasil diperbarui.');
    }

    public function destroyJenis($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        JenisRapat::findOrFail($id)->delete(); // soft delete
        return back()->with('success', 'Jenis rapat berhasil dihapus.');
    }

    public function restoreJenis($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        JenisRapat::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Jenis rapat berhasil direstore.');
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
