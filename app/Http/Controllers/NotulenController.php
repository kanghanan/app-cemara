<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notulen;
use App\Models\Dokumentasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NotulenBulananExport;

class NotulenController extends Controller
{
    // Menampilkan daftar notulen dengan filter
    public function index(Request $request)
    {
        $query = Notulen::with('user')->latest();

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        if ($request->filled('tema_rapat')) {
            $query->where('tema_rapat', 'like', '%' . $request->tema_rapat . '%');
        }

        if ($request->filled('jenis_rapat')) {
            $query->where('jenis_rapat', 'like', '%' . $request->jenis_rapat . '%');
        }

        if ($request->filled('seksi')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('seksi', $request->seksi);
            });
        }

        if ($request->filled('narasumber')) {
            $query->where('narasumber', 'like', '%' . $request->narasumber . '%');
        }

        $notulens = $query->paginate(10);

        return view('notulen.index', compact('notulens'));
    }

    // Menampilkan form input notulen
    public function create()
    {
        return view('notulen.create');
    }

    // Menyimpan notulen dan dokumentasi
    public function store(Request $request)
    {
        $request->validate([
            'tema_rapat' => 'required',
            'deskripsi' => 'required',
            'hari' => 'required',
            'tanggal' => 'required|date',
            'pemimpin_rapat' => 'required',
            'peserta_rapat' => 'required',
            'tempat_rapat' => 'required',
            'jenis_rapat' => 'required',
            'isi' => 'required',
            'narasumber' => 'nullable',
            'dokumentasi' => 'required|array|min:1',
            'dokumentasi.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $notulen = Notulen::create([
            'tema_rapat' => $request->tema_rapat,
            'deskripsi' => $request->deskripsi,
            'hari' => $request->hari,
            'tanggal' => $request->tanggal,
            'pemimpin_rapat' => $request->pemimpin_rapat,
            'peserta_rapat' => $request->peserta_rapat,
            'tempat_rapat' => $request->tempat_rapat,
            'jenis_rapat' => $request->jenis_rapat,
            'isi' => $request->isi,
            'narasumber' => $request->narasumber,
            'user_id' => auth()->id(),
        ]);

        foreach ($request->file('dokumentasi') as $file) {
            $path = $file->store('dokumentasi', 'public');

            $notulen->dokumentasi()->create([
                'path' => $path,
            ]);
        }

        return redirect()->route('notulen.index')->with('success', 'Notulen berhasil disimpan.');
    }

    // Menampilkan preview PDF notulen di browser
    public function previewPdf($id)
    {
        $notulen = Notulen::with(['user', 'dokumentasi'])->findOrFail($id);

        $pdf = Pdf::loadView('notulen.pdf', compact('notulen'))
                  ->setPaper('a4', 'portrait')
                  ->setOptions([
                      'defaultFont' => 'tahoma',
                      'isHtml5ParserEnabled' => true,
                      'isRemoteEnabled' => false,
                  ]);

        return $pdf->stream('preview-notulen-' . $notulen->id . '.pdf');
    }

    // Ekspor daftar notulen ke PDF berdasarkan filter
    public function exportListPdf(Request $request)
    {
        $query = Notulen::with('user')->latest();

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('tema_rapat', 'like', '%' . $request->q . '%')
                  ->orWhere('isi', 'like', '%' . $request->q . '%')
                  ->orWhere('tempat_rapat', 'like', '%' . $request->q . '%')
                  ->orWhere('pemimpin_rapat', 'like', '%' . $request->q . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        if ($request->filled('tema_rapat')) {
            $query->where('tema_rapat', 'like', '%' . $request->tema_rapat . '%');
        }

        if ($request->filled('jenis_rapat')) {
            $query->where('jenis_rapat', 'like', '%' . $request->jenis_rapat . '%');
        }

        if ($request->filled('seksi')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('seksi', $request->seksi);
            });
        }

        if ($request->filled('narasumber')) {
            $query->where('narasumber', 'like', '%' . $request->narasumber . '%');
        }

        $notulens = $query->get();

        $pdf = Pdf::loadView('notulen.list-pdf', compact('notulens'))
                  ->setPaper('a4', 'portrait')
                  ->setOptions([
                      'defaultFont' => 'tahoma',
                      'isHtml5ParserEnabled' => true,
                      'isRemoteEnabled' => false,
                  ]);

        return $pdf->stream('daftar-notulen.pdf');
    }

    public function exportBulananExcel(Request $request)
    {
        $bulan = $request->bulan ?? now()->format('Y-m');
        return Excel::download(new NotulenBulananExport($bulan), 'notulen-bulanan-' . $bulan . '.xlsx');
    }

    public function rekap(Request $request)
    {
        $query = Notulen::query();

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        if ($request->filled('seksi')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('seksi', $request->seksi);
            });
        }

        $perSeksi = $query->clone()
            ->join('users', 'notulens.user_id', '=', 'users.id')
            ->selectRaw('users.seksi, COUNT(*) as total')
            ->groupBy('users.seksi')
            ->get();

        $perBulan = $query->clone()
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan, COUNT(*) as total")
            ->groupBy('bulan')
            ->orderBy('bulan', 'desc')
            ->get();

        return view('notulen.rekap', compact('perSeksi', 'perBulan'));
    }
}