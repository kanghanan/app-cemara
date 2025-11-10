<?php

namespace App\Http\Controllers;
use App\Helpers\ImageHelper;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\{Gd\Driver as GdDriver,Imagick\Driver as ImagickDriver};
use Intervention\Image\Encoders\{JpegEncoder,PngEncoder};
use Carbon\Carbon;

use App\Models\{Dokumentasi, DraftNotulen, Notulen, User, Seksi, Rapat, JenisRapat};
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

        $query = Notulen::with(['user', 'jenisRapat', 'seksi'])->latest();

        // Filter akses berdasarkan role
        if ($role === 'seksi' && $userSeksi) {
            $query->whereHas('seksi', function ($q) use ($userSeksi) {
                $q->where('nama', $userSeksi)->orWhere('nama', 'Umum');
            });
        }

        // Filter dinamis
        $filters = [
            'judul_rapat'   => $request->q,
            'tema_rapat'    => $request->tema_rapat,
            'narasumber'    => $request->narasumber,
            'tanggal'       => $request->tanggal,
            'tanggal_awal'  => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir,
            'jenis_rapat'   => $request->jenis_rapat,
            'seksi'         => $request->seksi,
        ];

        // Pencarian umum
        if (!empty($filters['judul_rapat'])) {
            $keyword = $filters['judul_rapat'];
            $query->where(function ($q) use ($keyword) {
                $q->where('judul_rapat', 'like', "%{$keyword}%")
                ->orWhere('tema_rapat', 'like', "%{$keyword}%")
                ->orWhere('narasumber', 'like', "%{$keyword}%");
            });
        }

        // Filter tanggal tunggal
        if (!empty($filters['tanggal'])) {
            $query->whereDate('tanggal', $filters['tanggal']);
        }

        // Filter rentang tanggal
        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $query->whereBetween('tanggal', [$filters['tanggal_awal'], $filters['tanggal_akhir']]);
        }

        // Filter tema
        if (!empty($filters['tema_rapat'])) {
            $query->where('tema_rapat', 'like', '%' . $filters['tema_rapat'] . '%');
        }

        // Filter jenis rapat
        if (!empty($filters['jenis_rapat'])) {
            $query->whereHas('jenisRapat', function ($q) use ($filters) {
                $q->where('nama', 'like', '%' . $filters['jenis_rapat'] . '%');
            });
        }

        // Filter seksi (hanya untuk non-seksi)
        if (!empty($filters['seksi']) && $role !== 'seksi') {
            $query->whereHas('seksi', function ($q) use ($filters) {
                $q->where('nama', $filters['seksi']);
            });
        }

        // Filter narasumber
        if (!empty($filters['narasumber'])) {
            $query->where('narasumber', 'like', '%' . $filters['narasumber'] . '%');
        }

        $notulens = $query->paginate(10)->appends($request->query());
        $daftarJenisRapat = JenisRapat::orderBy('nama')->get();

        return view('notulen.index', compact('notulens', 'daftarJenisRapat'));
    }

    public function create()
    {
        $user = auth()->user();

        $rapat           = Rapat::where('seksi_id', $user->seksi_id)->get();
        $jenisRapatList  = JenisRapat::orderBy('nama')->get();
        $daftarSeksi     = Seksi::orderBy('nama')->get();

        return view('notulen.create', [
            'rapat'           => $rapat,
            'jenisRapatList'  => $jenisRapatList,
            'daftarSeksi'     => $daftarSeksi,
        ]);
    }

    public function saveDraft(Request $request)
    {
        $user = auth()->user();

        // Ambil semua input kecuali _token
        $payload = $request->except('_token');

        // 🔍 Tambahkan log isi payload untuk debugging
        \Log::info('Payload draft:', $payload);

        // Simpan atau update draft
        $draft = DraftNotulen::updateOrCreate(
            ['user_id' => $user->id],
            [
                'judul_rapat' => $request->input('judul_rapat'),
                'tema_rapat'  => $request->input('tema_rapat'),
                'isi'         => $request->input('isi'),
                'payload'     => json_encode($payload),
            ]
        );

        \Log::info('Draft notulen disimpan oleh user ID: ' . $user->id);

        return response()->json(['status' => 'saved']);
    }

    public function destroy($id)
    {
        $notulen = Notulen::with('dokumentasi')->findOrFail($id);

        foreach ($notulen->dokumentasi as $foto) {
            try {
                Storage::disk('public')->delete($foto->path);
                $foto->delete();
            } catch (\Exception $e) {
                \Log::error('Gagal hapus dokumentasi: ' . $e->getMessage());
            }
        }

        $notulen->delete();

        return redirect()->route('notulen.index')->with('success', 'Notulen berhasil dihapus.');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'tema_rapat'       => 'required|string|max:255',
            'judul_rapat'      => 'required|string|max:255',
            'deskripsi'        => 'required|string',
            'hari'             => 'required|string|max:20',
            'tanggal'          => 'required|date',
            'jam_mulai'        => 'required|date_format:H:i',
            'jam_selesai'      => 'required|date_format:H:i|after:jam_mulai',
            'pemimpin_rapat'   => 'required|string|max:255',
            'peserta_rapat'    => 'required|string',
            'tempat_rapat'     => 'required|string|max:255',
            'jenis_rapat_id'   => 'required|exists:jenis_rapats,id',
            'isi'              => 'required|string',
            'narasumber'       => 'nullable|string',
            'rapat_id'         => 'nullable|exists:rapats,id',
            'seksi_id'         => 'required|exists:seksi,id',
            'nama_notulis'     => 'required|string|max:255',
            'dokumentasi'      => 'required|array|min:1|max:6',
            'dokumentasi.*'    => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        // Cek akses seksi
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
            'status'  => $status,
        ]);

        // Pilih driver: Imagick jika tersedia, fallback ke GD
        $driver = class_exists(\Imagick::class) ? new ImagickDriver() : new GdDriver();
        $imageManager = new ImageManager($driver);

        // Simpan dokumentasi
            foreach ($request->file('dokumentasi') as $file) {
                if (!$file || !$file->isValid()) {
                    \Log::warning('File tidak valid: ' . ($file ? $file->getClientOriginalName() : 'null'));
                    continue;
                }

                $ext = strtolower($file->getClientOriginalExtension());
                if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    return back()->withErrors(['dokumentasi' => 'Format gambar tidak didukung.']);
                }

                $filename = uniqid('foto_') . '.' . $ext;
                $finalPath = 'dokumentasi/' . $filename;

                $image = $imageManager->read($file->getRealPath());

                $originalWidth = $image->width();
                $originalHeight = $image->height();
                $targetWidth = 1024;

                if ($originalWidth > $targetWidth) {
                    $targetHeight = intval(($originalHeight / $originalWidth) * $targetWidth);
                    $image = $image->resize($targetWidth, $targetHeight);
                } else {
                    // Fallback: tetap resize ke ukuran asli agar konsisten
                    $image = $image->resize($originalWidth, $originalHeight);
                }

                
                /*$image = $imageManager->read($file->getRealPath())
                    ->resize(1024, null, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });*/
                    //->encode($ext, 85); // kompresi ringan

                if ($ext === 'jpg' || $ext === 'jpeg') {
                    $encoder = new JpegEncoder(quality: 85);
                } elseif ($ext === 'png') {
                    $encoder = new PngEncoder();
                } else {
                    throw new \Exception("Format tidak didukung: $ext");
                }
                $image = $image->encode($encoder);

                Storage::disk('public')->put($finalPath, (string) $image);

                Dokumentasi::create([
                    'notulen_id' => $notulen->id,
                    'path'       => $finalPath,
                    'nama_file'  => $file->getClientOriginalName(),
                ]);

                \Log::info('Dokumentasi disimpan: ' . $finalPath);
            }
        return redirect()->route('notulen.index')->with('success', 'Notulen berhasil disimpan.');
    }

    public function edit($id)
    {
        $notulen         = Notulen::with('dokumentasi')->findOrFail($id);
        $jenisRapatList  = JenisRapat::orderBy('nama')->get();
        $daftarSeksi     = Seksi::orderBy('nama')->get();

        return view('notulen.edit', [
            'notulen'         => $notulen,
            'jenisRapatList'  => $jenisRapatList,
            'daftarSeksi'     => $daftarSeksi,
        ]);
    }

    public function update(Request $request, Notulen $notulen)
    {
        $validated = $request->validate([
            'tema_rapat'            => 'required|string|max:255',
            'judul_rapat'           => 'required|string|max:255',
            'deskripsi'             => 'required|string',
            'hari'                  => 'required|string|max:20',
            'tanggal'               => 'required|date',
            'jam_mulai'             => 'required|date_format:H:i',
            'jam_selesai'           => 'required|date_format:H:i|after:jam_mulai',
            'pemimpin_rapat'        => 'required|string|max:255',
            'peserta_rapat'         => 'required|string',
            'tempat_rapat'          => 'required|string|max:255',
            'jenis_rapat_id'        => 'required|exists:jenis_rapats,id',
            'isi'                   => 'required|string',
            'narasumber'            => 'nullable|string',
            'rapat_id'              => 'nullable|exists:rapats,id',
            'seksi_id'              => 'required|exists:seksi,id',
            'nama_notulis'          => 'required|string|max:255',
            'dokumentasi'           => 'nullable|array|max:6',
            'dokumentasi.*'         => 'image|mimes:jpg,jpeg,png|max:2048',
            'hapus_dokumentasi'     => 'nullable|array',
            'hapus_dokumentasi.*'   => 'exists:dokumentasis,id',
        ]);

        // Update data notulen
        $notulen->update($validated);

        // Log untuk memastikan data benar-benar berubah:
        \Log::info('Notulen setelah update:', $notulen->refresh()->toArray());

        // Hapus dokumentasi lama jika diminta
        if ($request->filled('hapus_dokumentasi')) {
            foreach ($request->hapus_dokumentasi as $id) {
                $dok = Dokumentasi::find($id);
                if ($dok) {
                    Storage::disk('public')->delete($dok->path);
                    $dok->delete();
                }
            }
        }

        $newFiles = $request->file('dokumentasi') ?? [];
        // Tambahkan log di sini
        \Log::info('Jumlah file baru: ' . count($request->file('dokumentasi') ?? []));
        
        
        // Hitung dokumentasi lama setelah penghapusan
        $existingCount = $notulen->dokumentasi()->count();
        $newCount = count($newFiles);
        //$newCount = is_array($newFiles) ? count($newFiles) : 1;

        \Log::info('Jumlah file yang akan diupload: ' . count($newFiles));
        
        // Batasi total maksimal 5 foto
        if ($existingCount + $newCount > 6) {
            return back()->withErrors([
                'dokumentasi' => 'Total dokumentasi tidak boleh lebih dari 6 foto.'
            ])->withInput();
        }

         // Pilih driver: Imagick jika tersedia, fallback ke GD
        $driver = class_exists(\Imagick::class) ? new ImagickDriver() : new GdDriver();
        $imageManager = new ImageManager($driver);

        // Proses upload
        foreach ((array) $newFiles as $file) {
            if (!$file || !$file->isValid()) {
                \Log::warning('File tidak valid: ' . ($file ? $file->getClientOriginalName() : 'null'));
                continue;
            }

            try {
                $ext = strtolower($file->getClientOriginalExtension());
                if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    return back()->withErrors(['dokumentasi' => 'Format gambar tidak didukung.']);
                }
                \Log::info('Mulai proses file: ' . $file->getClientOriginalName());

                //$tempPath = $file->store('temp');
                //$fullPath = Storage::path($tempPath);
                //\Log::info('File disimpan sementara di: ' . $fullPath);

                $filename = uniqid('foto_') . '.' . $ext;
                $finalPath = 'dokumentasi/' . $filename;
                
                // Resize dan kompresi
                //SpatieImage::load($fullPath)->width(1024)->height(768)->quality(70)->save();
                
                // ✅ Resize dan encode dengan encoder sesuai format
                $image = $imageManager->read($file->getRealPath());

                $originalWidth = $image->width();
                $originalHeight = $image->height();
                $targetWidth = 1024;

                if ($originalWidth > $targetWidth) {
                    $targetHeight = intval(($originalHeight / $originalWidth) * $targetWidth);
                    $image = $image->resize($targetWidth, $targetHeight);
                }

                if ($ext === 'jpg' || $ext === 'jpeg') {
                    $encoder = new JpegEncoder(quality: 85);
                } elseif ($ext === 'png') {
                    $encoder = new PngEncoder();
                } else {
                    throw new \Exception("Format tidak didukung: $ext");
                }

                $image = $image->encode($encoder);

                Storage::disk('public')->put($finalPath, (string) $image);
                \Spatie\ImageOptimizer\OptimizerChainFactory::create()->optimize(Storage::path('public/' . $finalPath));

                // Optimasi
                $fullPath = Storage::path('public/' . $finalPath);
                //OptimizerChainFactory::create()->optimize($fullPath);

                Dokumentasi::create([
                    'notulen_id' => $notulen->id,
                    'path'       => $finalPath,
                    'nama_file'  => $file->getClientOriginalName(),
                ]);

                \Log::info('Dokumentasi berhasil disimpan: ' . $finalPath);
            } catch (\Exception $e) {
                \Log::error('Gagal proses dokumentasi: ' . $e->getMessage());
            }
        }
        return redirect()->route('notulen.index')->with('success', 'Notulen berhasil diperbarui.');
    }

    public function preview($id)
    {
        $data = $this->getNotulenData($id); // hasilnya array
        return view('notulen.preview-pdf', $data); // kirim semua variabel
    }

    public function download(Request $request, $id)
    {
        $data = $this->getNotulenData($id);
        $filename = $request->nama_file ?? 'notulen-rapat.pdf';

        $pdf = Pdf::loadView('notulen.pdf', $data)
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
        $data = $this->getNotulenData($id);

        $pdf = Pdf::loadView('notulen.pdf', $data)
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'defaultFont' => 'sans-serif',
            ]);

        return $pdf->stream('preview-notulen-' . $data['notulen']->id . '.pdf');
    }

    public function exportPdf($id)
    {
        // Ambil data notulen lengkap
        $data = $this->getNotulenData($id); // hasilnya array: ['notulen' => ..., 'logoBase64' => ..., dst]

        // Render HTML dari Blade
        $html = view('notulen.pdf', $data)->render();

        // Tentukan nama dan path file PDF
        $filename = 'notulen-' . $data['notulen']->id . '.pdf';
        $relativePath = 'pdf/' . $filename;
        $fullPath = storage_path('app/public/' . $relativePath);

        // Pastikan folder pdf ada
        Storage::disk('public')->makeDirectory('pdf');

        // Render PDF dengan Browsershot
        Browsershot::html($html)
            ->setOption('timeout', 300000) // Naikkan timeout jadi 5 menit
            ->waitUntilNetworkIdle(false) // Atau ganti jadi 'load' jika file lokal
            ->noSandbox() // Hapus duplikat --no-sandbox
            ->disableGpu()
            ->windowSize(1200, 800)
            ->format('A4')
            ->margins(20, 30, 20, 30)
            ->save($fullPath);

        // Kirim file sebagai download dan hapus setelah dikirim
        return response()->download($fullPath)->deleteFileAfterSend(true);
    }

    private function getNotulenData($id)
    {
        $notulen = Notulen::with(['user', 'dokumentasi', 'jenisRapat'])->findOrFail($id);

        $logoPath = public_path('images/logo-kemenag.png');
        $logoBase64 = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : null;

        $fotoBase64List = [];
        foreach ($notulen->dokumentasi as $foto) {
            $path = storage_path('app/public/' . $foto->path);
            if (file_exists($path)) {
                $fotoBase64List[] = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($path));
            }
        }

        $jam_mulai   = Carbon::parse($notulen->jam_mulai)->format('H:i');
        $jam_selesai = Carbon::parse($notulen->jam_selesai)->format('H:i');

        return compact('notulen', 'logoBase64', 'jam_mulai', 'jam_selesai', 'fotoBase64List');
    }

    public function exportListPdf(Request $request)
    {
        $user = auth()->user();
        $role = $user->role;
        $userSeksiId = $user->seksi_id;

        $query = Notulen::with(['user', 'jenisRapat', 'seksi'])->latest();

        if (in_array($role, ['seksi', 'pegawai']) && $userSeksiId) {
            $query->where('seksi_id', $userSeksiId);
        }

        $filters = [
            'q'             => $request->q,
            'tanggal'       => $request->tanggal,
            'tanggal_awal'  => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir,
            'tema_rapat'    => $request->tema_rapat,
            'jenis_rapat'   => $request->jenis_rapat,
            'seksi'         => $request->seksi,
            'narasumber'    => $request->narasumber,
        ];

        if (!empty($filters['q'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('tema_rapat', 'like', '%' . $filters['q'] . '%')
                ->orWhere('isi', 'like', '%' . $filters['q'] . '%')
                ->orWhere('tempat_rapat', 'like', '%' . $filters['q'] . '%')
                ->orWhere('pemimpin_rapat', 'like', '%' . $filters['q'] . '%')
                ->orWhere('deskripsi', 'like', '%' . $filters['q'] . '%');
            });
        }

        if (!empty($filters['tanggal'])) {
            $query->whereDate('tanggal', $filters['tanggal']);
        }

        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $query->whereBetween('tanggal', [$filters['tanggal_awal'], $filters['tanggal_akhir']]);
        }

        if (!empty($filters['tema_rapat'])) {
            $query->where('tema_rapat', 'like', '%' . $filters['tema_rapat'] . '%');
        }

        if (!empty($filters['jenis_rapat'])) {
            $query->whereHas('jenisRapat', function ($q) use ($filters) {
                $q->where('nama', 'like', '%' . $filters['jenis_rapat'] . '%');
            });
        }

        if (!empty($filters['seksi'])) {
            $query->whereHas('seksi', function ($q) use ($filters) {
                $q->where('nama', $filters['seksi']);
            });
        }

        if (!empty($filters['narasumber'])) {
            $query->where('narasumber', 'like', '%' . $filters['narasumber'] . '%');
        }

        $notulens = $query->get();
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

        $perSeksi = (clone $query)
            ->selectRaw('seksi, COUNT(*) as total')
            ->groupBy('seksi')
            ->get();

        $perBulan = (clone $query)
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan, COUNT(*) as total")
            ->groupBy('bulan')
            ->orderBy('bulan', 'desc')
            ->get();

        $perTahun = (clone $query)
            ->selectRaw("YEAR(tanggal) as tahun, COUNT(*) as total")
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->get();

        $grafikLabels = $perBulan->pluck('bulan')->map(fn($b) => Carbon::parse($b . '-01')->translatedFormat('F Y'))->toArray();
        $grafikData   = $perBulan->pluck('total')->toArray();

        return view('notulen.rekap', compact('perSeksi', 'perBulan', 'perTahun', 'grafikLabels', 'grafikData'));
    }
}