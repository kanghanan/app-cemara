<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

use App\Models\{Dokumentasi, Notulen, User, Seksi, Rapat, JenisRapat};
use App\Exports\NotulenBulananExport;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;
use Spatie\Image\Image as SpatieImage;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class NotulenController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $role = $user->role;
        $userSeksi = $user->seksi->nama ?? null;

        // Query awal dengan eager loading relasi
        $query = Notulen::with(['user', 'jenisRapat', 'seksi'])->latest();

        // Batasi akses berdasarkan role: jika role 'seksi', tampilkan notulen miliknya dan seksi 'Umum'
        if ($role === 'seksi' && $userSeksi) {
            $query->whereHas('seksi', function ($q) use ($userSeksi) {
                $q->where('nama', $userSeksi)->orWhere('nama', 'Umum');
            });
        }

        // Pencarian umum (judul, tema, narasumber)
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('judul_rapat', 'like', "%{$keyword}%")
                ->orWhere('tema_rapat', 'like', "%{$keyword}%")
                ->orWhere('narasumber', 'like', "%{$keyword}%");
            });
        }

        // Filter tanggal tunggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter rentang tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        // Filter tema rapat
        if ($request->filled('tema_rapat')) {
            $query->where('tema_rapat', 'like', '%' . $request->tema_rapat . '%');
        }

        // Filter jenis rapat
        if ($request->filled('jenis_rapat')) {
            $query->whereHas('jenisRapat', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->jenis_rapat . '%');
            });
        }

        // Filter seksi: hanya aktif untuk role selain 'seksi'
        if ($request->filled('seksi') && $role !== 'seksi') {
            $query->whereHas('seksi', function ($q) use ($request) {
                $q->where('nama', $request->seksi);
            });
        }

        // Filter narasumber
        if ($request->filled('narasumber')) {
            $query->where('narasumber', 'like', '%' . $request->narasumber . '%');
        }

        // Ambil data paginasi
        $notulens = $query->paginate(10)->appends($request->query());

        // Ambil daftar jenis rapat untuk filter
        $daftarJenisRapat = JenisRapat::orderBy('nama')->get();

        return view('notulen.index', compact('notulens', 'daftarJenisRapat'));
    }

    public function create()
    {
        $user = auth()->user();

        // Ambil rapat sesuai seksi user (pastikan relasi pakai seksi_id)
        $rapat = Rapat::where('seksi_id', $user->seksi_id)->get();

        $jenisRapatList = JenisRapat::orderBy('nama')->get();
        $daftarSeksi = Seksi::orderBy('nama')->get();

        return view('notulen.create', compact('rapat', 'jenisRapatList', 'daftarSeksi'));
    }


    public function saveDraft(Request $request)
    {
        $user = auth()->user();

        // Simpan draft notulen berdasarkan user
        $draft = DraftNotulen::updateOrCreate(
            ['user_id' => $user->id],
            [
                'judul_rapat' => $request->judul_rapat,
                'tema_rapat' => $request->tema_rapat,
                'isi' => $request->isi,
                'payload' => json_encode($request->except('_token')),
            ]
        );

        return response()->json(['status' => 'saved']);
    }

    public function edit($id)
    {
        $notulen = Notulen::with('dokumentasi')->findOrFail($id); // Ambil notulen + dokumentasi
        $jenisRapatList = JenisRapat::orderBy('nama')->get();     // Untuk dropdown jenis rapat
        $daftarSeksi = Seksi::orderBy('nama')->get();             // Untuk dropdown seksi/gara

        return view('notulen.edit', compact('notulen', 'jenisRapatList', 'daftarSeksi'));
    }

    public function destroy($id)
    {
        $notulen = Notulen::findOrFail($id);

        // Hapus dokumentasi terkait
        foreach ($notulen->dokumentasi as $foto) {
            Storage::disk('public')->delete($foto->path);
            $foto->delete();
        }

        $notulen->delete();

        return redirect()->route('notulen.index')->with('success', 'Notulen berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tema_rapat' => 'required|string|max:255',
            'judul_rapat' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'hari' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'pemimpin_rapat' => 'required|string|max:255',
            'peserta_rapat' => 'required|string',
            'tempat_rapat' => 'required|string|max:255',
            'jenis_rapat_id' => 'required|exists:jenis_rapats,id',
            'isi' => 'required|string',
            'narasumber' => 'nullable|string',
            'rapat_id' => 'nullable|exists:rapats,id',
            'seksi_id' => 'required|exists:seksi,id',
            'nama_notulis' => 'required|string|max:255',
            'dokumentasi' => 'required|array|min:1|max:5',
            'dokumentasi.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        if ($request->filled('rapat_id')) {
            $rapat = Rapat::findOrFail($request->rapat_id);
            if ($rapat->seksi_id !== $user->seksi_id) {
                abort(403, 'Anda tidak memiliki akses untuk menulis notulen di seksi ini.');
            }
        }

        $status = $request->tanggal < now()->toDateString() ? 'terlaksana' : 'akan datang';

        $notulen = Notulen::create([
            ...$validated,
            'user_id' => $user->id,
            'status' => $status,
        ]);

        // Ambil file dokumentasi
        $newFiles = $request->file('dokumentasi') ?? [];

        // Fallback jika hanya satu file
        if (!is_array($newFiles)) {
            \Log::warning('Format dokumentasi bukan array, fallback ke satu file.');
            $newFiles = [$newFiles];
        }

        // Proses dokumentasi baru
        foreach ($newFiles as $file) {
            if ($file && $file->isValid()) {
                $tempPath = $file->store('temp');
                $fullPath = storage_path('app/' . $tempPath);

                if (!file_exists($fullPath)) {
                    \Log::warning('File sementara tidak ditemukan: ' . $fullPath);
                    continue;
                }

                try {
                    SpatieImage::load($fullPath)
                        ->width(1024)
                        ->height(768)
                        ->quality(70)
                        ->save();

                    OptimizerChainFactory::create()->optimize($fullPath);
                } catch (\Exception $e) {
                    \Log::error('Gagal proses gambar: ' . $e->getMessage());
                    continue;
                }

                $filename = uniqid('foto_') . '.' . $file->getClientOriginalExtension();
                $finalPath = 'dokumentasi/' . $filename;

                if (Storage::exists($tempPath)) {
                    Storage::disk('public')->put($finalPath, file_get_contents($fullPath));
                    Storage::delete($tempPath);

                    try {
                        $notulen->dokumentasi()->create(['path' => $finalPath]);
                        \Log::info('Dokumentasi berhasil disimpan: ' . $finalPath);
                    } catch (\Exception $e) {
                        \Log::error('Gagal simpan dokumentasi ke DB: ' . $e->getMessage());
                    }
                } else {
                    \Log::error('File tidak ditemukan saat akan disimpan: ' . $tempPath);
                }
            }
        }

        return redirect()->route('notulen.index')->with('success', 'Notulen berhasil disimpan.');
    }

    public function update(Request $request, Notulen $notulen)
    {
        $validated = $request->validate([
            'tema_rapat' => 'required|string|max:255',
            'judul_rapat' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'hari' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'pemimpin_rapat' => 'required|string|max:255',
            'peserta_rapat' => 'required|string',
            'tempat_rapat' => 'required|string|max:255',
            'jenis_rapat_id' => 'required|exists:jenis_rapats,id',
            'isi' => 'required|string',
            'narasumber' => 'nullable|string',
            'rapat_id' => 'nullable|exists:rapats,id',
            'seksi_id' => 'required|exists:seksi,id',
            'nama_notulis' => 'required|string|max:255',
            'dokumentasi' => 'nullable|array|max:5',
            'dokumentasi.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $notulen->update($validated);

        // Hitung jumlah dokumentasi lama
        $existingCount = $notulen->dokumentasi()->count();

        // Ambil file baru
        $newFiles = $request->file('dokumentasi') ?? [];

        // Fallback jika hanya satu file
        if (!is_array($newFiles)) {
            \Log::warning('Format dokumentasi bukan array, fallback ke satu file.');
            $newFiles = [$newFiles];
        }

        $newCount = count($newFiles);

        // Batasi total maksimal 5 foto
        if ($existingCount + $newCount > 5) {
            return back()->withErrors(['dokumentasi' => 'Total dokumentasi tidak boleh lebih dari 5 foto.'])->withInput();
        }

        // Proses dokumentasi baru
        foreach ($newFiles as $file) {
            if ($file && $file->isValid()) {
                $tempPath = $file->store('temp');
                $fullPath = storage_path('app/' . $tempPath);

                if (!file_exists($fullPath)) {
                    \Log::warning('File sementara tidak ditemukan: ' . $fullPath);
                    continue;
                }

                try {
                    SpatieImage::load($fullPath)
                        ->width(1024)
                        ->height(768)
                        ->quality(70)
                        ->save();

                    OptimizerChainFactory::create()->optimize($fullPath);
                } catch (\Exception $e) {
                    \Log::error('Gagal proses gambar: ' . $e->getMessage());
                    continue;
                }

                $filename = uniqid('foto_') . '.' . $file->getClientOriginalExtension();
                $finalPath = 'dokumentasi/' . $filename;

                if (Storage::exists($tempPath)) {
                    Storage::disk('public')->put($finalPath, file_get_contents($fullPath));
                    Storage::delete($tempPath);

                    //$notulen->dokumentasi()->create(['path' => $finalPath]);
                    Dokumentasi::create([
                        'notulen_id' => $notulen->id,
                        'path' => $finalPath,
                    ]);
                } else {
                    \Log::error('File tidak ditemukan saat akan disimpan: ' . $tempPath);
                }
            }
        }

        return redirect()->route('notulen.index')->with('success', 'Notulen berhasil diperbarui.');
    }

    public function preview($id)
    {
        $notulen = $this->getNotulenData($id);
        return view('notulen.preview-pdf', $notulen);
    }

    public function download(Request $request, $id)
    {
        $notulen = $this->getNotulenData($id);
        $filename = $request->nama_file ?? 'notulen-rapat.pdf';

        $pdf = Pdf::loadView('notulen.pdf', $notulen)
                ->setPaper('A4', 'portrait')
                ->setOptions([
                    'isRemoteEnabled' => true,
                    'isHtml5ParserEnabled' => true,
                    'defaultFont' => 'sans-serif',
                ]);

        return $pdf->download($filename);
    }

    public function previewPdf($id)
    {
        $notulen = $this->getNotulenData($id);

        $pdf = Pdf::loadView('notulen.pdf', $notulen)
                ->setPaper('A4', 'portrait')
                ->setOptions([
                    'isRemoteEnabled' => true,
                    'isHtml5ParserEnabled' => true,
                    'defaultFont' => 'sans-serif',
                ]);

        return $pdf->stream('preview-notulen-' . $notulen['notulen']->id . '.pdf');
    }

    public function exportPdf($id)
    {
        // Ambil data notulen lengkap
        $notulen = $this->getNotulenData($id);

        // Render HTML dari Blade
        $html = view('notulen.pdf', $notulen)->render();

        // Tentukan nama dan path file PDF
        $filename = 'notulen-' . $notulen['notulen']->id . '.pdf';
        $relativePath = 'pdf/' . $filename;
        $fullPath = storage_path('app/public/' . $relativePath);

        // Pastikan folder pdf ada
        Storage::disk('public')->makeDirectory('pdf');

        // Render PDF dengan Browsershot
        Browsershot::html($html)
            ->setOption('no-sandbox', true)
            ->format('A4')
            ->margins(10, 10, 10, 10)
            ->save($fullPath);

        // Kirim file sebagai download dan hapus setelah dikirim
        return response()->download($fullPath)->deleteFileAfterSend(true);
    }

    private function getNotulenData($id)
    {
        $notulen = Notulen::with(['user', 'dokumentasi', 'jenisRapat'])->findOrFail($id);
        $logoPath = public_path('images/logo-kemenag.png');
        $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        $jam_mulai = Carbon::parse($notulen->jam_mulai)->format('H:i');
        $jam_selesai = Carbon::parse($notulen->jam_selesai)->format('H:i');

        return compact('notulen', 'logoBase64', 'jam_mulai', 'jam_selesai');
    }

    public function exportListPdf(Request $request)
    {
        $user = auth()->user();
        $role = $user->role;
        $userSeksiId = $user->seksi_id;

        $query = Notulen::with(['user', 'jenisRapat', 'seksi'])->latest();

        // Filter akses berdasarkan role
        if (in_array($role, ['seksi', 'pegawai']) && $userSeksiId) {
            $query->where('seksi_id', $userSeksiId);
        }

        // Filter pencarian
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
            $query->whereHas('seksi', function ($q) use ($request) {
                $q->where('nama', $request->seksi);
            });
        }

        if ($request->filled('narasumber')) {
            $query->where('narasumber', 'like', '%' . $request->narasumber . '%');
        }

        $notulens = $query->get();

        // Ambil penandatangan dari relasi seksi
        $penandatangan = $user->seksi;

        $pdf = Pdf::loadView('notulen.list-pdf', compact('notulens', 'penandatangan'))
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'defaultFont' => 'sans-serif',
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

        $perTahun = $query->clone()
            ->selectRaw("YEAR(tanggal) as tahun, COUNT(*) as total")
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->get();

        // Konversi untuk grafik agar aman di Blade
        $grafikLabels = $perBulan->pluck('bulan')->map(fn($b) => \Carbon\Carbon::parse($b . '-01')->translatedFormat('F Y'))->toArray();
        $grafikData = $perBulan->pluck('total')->toArray();

        return view('notulen.rekap', compact('perSeksi', 'perBulan', 'perTahun', 'grafikLabels', 'grafikData'));
    }
}