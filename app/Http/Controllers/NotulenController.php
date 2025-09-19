<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notulen;
use App\Models\Dokumentasi;
use App\Models\Rapat;
use App\Models\JenisRapat;
use App\Models\Seksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use App\Exports\NotulenBulananExport;

class NotulenController extends Controller
{
    public function index(Request $request)
    {
        $query = Notulen::with(['user', 'jenisRapat'])->latest();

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
            $query->whereHas('jenisRapat', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->jenis_rapat . '%');
            });
        }

        if ($request->filled('seksi')) {
            $query->where('seksi', $request->seksi);
        }

        if ($request->filled('narasumber')) {
            $query->where('narasumber', 'like', '%' . $request->narasumber . '%');
        }

        $notulens = $query->paginate(10);

        return view('notulen.index', compact('notulens'));
    }

    public function create()
    {
        $user = auth()->user();
        $rapat = Rapat::where('seksi', $user->seksi)->get();
        $jenisRapatList = JenisRapat::orderBy('nama')->get();
        $daftarSeksi = Seksi::orderBy('nama')->get();

        return view('notulen.create', compact('rapat', 'jenisRapatList', 'daftarSeksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tema_rapat' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'hari' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'pemimpin_rapat' => 'required|string|max:255',
            'peserta_rapat' => 'required|string',
            'tempat_rapat' => 'required|string|max:255',
            'jenis_rapat_id' => 'required|exists:jenis_rapats,id',
            'isi' => 'required|string',
            'narasumber' => 'nullable|string',
            'rapat_id' => 'nullable|exists:rapats,id',
            'dokumentasi' => 'required|array|min:1|max:5',
            'dokumentasi.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        if ($request->filled('rapat_id')) {
            $rapat = Rapat::findOrFail($request->rapat_id);
            if ($rapat->seksi !== $user->seksi) {
                abort(403, 'Anda tidak memiliki akses untuk menulis notulen di seksi ini.');
            }
        }

        $notulen = Notulen::create([
            'tema_rapat' => $request->tema_rapat,
            'deskripsi' => $request->deskripsi,
            'hari' => $request->hari,
            'tanggal' => $request->tanggal,
            'pemimpin_rapat' => $request->pemimpin_rapat,
            'peserta_rapat' => $request->peserta_rapat,
            'tempat_rapat' => $request->tempat_rapat,
            'jenis_rapat_id' => $request->jenis_rapat_id,
            'isi' => $request->isi,
            'narasumber' => $request->narasumber,
            'rapat_id' => $request->rapat_id,
            'user_id' => $user->id,
            'seksi' => $user->seksi,
        ]);

        foreach ($request->file('dokumentasi') as $file) {
            $image = Image::make($file)
                ->resize(1024, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('jpg', 75);

            $filename = uniqid() . '.jpg';
            $path = 'dokumentasi/' . $filename;
            Storage::disk('public')->put($path, $image);

            $notulen->dokumentasi()->create(['path' => $path]);
        }

        return redirect()->route('notulen.index')->with('success', 'Notulen berhasil disimpan.');
    }

    public function previewPdf($id)
    {
        $notulen = Notulen::with(['user', 'dokumentasi', 'jenisRapat'])->findOrFail($id);

        $pdf = Pdf::loadView('notulen.pdf', compact('notulen'))
                  ->setPaper('a4', 'portrait')
                  ->setOptions([
                      'isRemoteEnabled' => true,
                      'isHtml5ParserEnabled' => true,
                      'defaultFont' => 'tahoma',
                  ]);

        return $pdf->stream('preview-notulen-' . $notulen->id . '.pdf');
    }

    public function exportListPdf(Request $request)
    {
        $query = Notulen::with(['user', 'jenisRapat'])->latest();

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
            $query->whereHas('jenisRapat', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->jenis_rapat . '%');
            });
        }

        if ($request->filled('seksi')) {
            $query->where('seksi', $request->seksi);
        }

        if ($request->filled('narasumber')) {
            $query->where('narasumber', 'like', '%' . $request->narasumber . '%');
        }

        $notulens = $query->get();

        $pdf = Pdf::loadView('notulen.list-pdf', compact('notulens'))
                  ->setPaper('a4', 'portrait')
                  ->setOptions([
                      'isRemoteEnabled' => true,
                      'isHtml5ParserEnabled' => true,
                      'defaultFont' => 'tahoma',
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
            $query->where('seksi', $request->seksi);
        }

        $perSeksi = $query->clone()
            ->selectRaw('seksi, COUNT(*) as total')
            ->groupBy('seksi')
            ->get();

        $perBulan = $query->clone()
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan, COUNT(*) as total")
            ->groupBy('bulan')
            ->orderBy('bulan', 'desc')
            ->get();

        return view('notulen.rekap', compact('perSeksi', 'perBulan'));
    }
}
