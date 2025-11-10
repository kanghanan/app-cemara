<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Seksi;
use App\Models\JenisRapat;

class JadwalController extends Controller
{
    // Tampilkan daftar jadwal rapat dengan filter
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Jadwal::with(['seksi', 'jenisRapat']);

        // 🔍 Filter keyword
        if ($request->filled('keyword')) {
            $keyword = '%' . $request->keyword . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('judul_rapat', 'LIKE', $keyword)
                ->orWhere('agenda', 'LIKE', $keyword)
                ->orWhere('tema_rapat', 'LIKE', $keyword)
                ->orWhereHas('seksi', fn($s) => $s->where('nama', 'LIKE', $keyword))
                ->orWhereHas('jenisRapat', fn($j) => $j->where('nama', 'LIKE', $keyword));
            });
        }

        // 🔍 Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // 🔒 Filter seksi berdasarkan dropdown dan role
        $role = $user->role;
        $seksiNamaUser = strtolower($user->seksi->nama ?? '');
        $seksiIdUser = $user->seksi_id;

        if ($request->filled('seksi_id')) {
            $seksiDipilih = Seksi::find($request->seksi_id);
            $namaSeksiDipilih = strtolower($seksiDipilih->nama ?? '');

            if ($namaSeksiDipilih === 'umum') {
                // Jika seksi "Umum" dipilih → tampilkan semua rapat
                // Tidak perlu filter
            } else {
                // Filter berdasarkan seksi yang dipilih
                $query->where('seksi_id', $seksiDipilih->id);
            }
        } else {
            // Jika tidak memilih seksi di dropdown
            if (!in_array($role, ['admin', 'pimpinan', 'sekretaris', 'notulis']) && $seksiNamaUser !== 'umum') {
                // Role biasa dan bukan seksi umum → hanya lihat miliknya
                $query->where('seksi_id', $seksiIdUser);
            }
            // Jika role khusus atau seksi umum → tampilkan semua
        }



        $jadwalRapat = $query->orderBy('tanggal', 'desc')->paginate(10)->withQueryString();
        $daftarSeksi = Seksi::orderBy('nama')->get();
        $daftarJenis = JenisRapat::orderBy('nama')->get();

        return view('rapat.jadwal.index', compact('jadwalRapat', 'daftarSeksi', 'daftarJenis'));
    }

    // Form tambah jadwal
    public function create()
    {
        $daftarJenis = JenisRapat::orderBy('nama')->get();
        $daftarSeksi = Seksi::orderBy('nama')->get();

        return view('rapat.jadwal.create', compact('daftarJenis', 'daftarSeksi'));
    }

    // Simpan jadwal baru
    public function store(Request $request)
    {
        $request->validate([
            'judul_rapat'        => 'required|string|max:255',
            'agenda'             => 'required|string|max:255',
            'jenis_rapat_id'     => 'required|exists:jenis_rapats,id',
            'seksi_id'           => 'required|exists:seksi,id',
            'tanggal'            => 'required|date',
            'waktu'              => 'required|date_format:H:i',
            'tempat'             => 'required|string|max:255',
            'penanggung_jawab'   => 'required|string|max:255',
        ]);

        Jadwal::create($request->only([
            'judul_rapat',
            'agenda',
            'jenis_rapat_id',
            'seksi_id',
            'tanggal',
            'waktu',
            'tempat',
            'penanggung_jawab',
        ]));

        return redirect()->route('rapat.jadwal.index')->with('success', 'Jadwal rapat berhasil ditambahkan.');
    }

    // Form edit jadwal
    public function edit(Jadwal $jadwal)
    {
        $daftarJenis = JenisRapat::orderBy('nama')->get();
        $daftarSeksi = Seksi::orderBy('nama')->get();

        return view('rapat.jadwal.edit', compact('jadwal', 'daftarJenis', 'daftarSeksi'));
    }

    // Update jadwal
    public function update(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'judul_rapat'        => 'required|string|max:255',
            'agenda'             => 'required|string|max:255',
            'tanggal'            => 'required|date',
            'waktu'              => 'required|date_format:H:i',
            'tempat'             => 'required|string|max:255',
            'jenis_rapat_id'     => 'required|exists:jenis_rapats,id',
            'seksi_id'           => 'required|exists:seksi,id',
            'penanggung_jawab'   => 'required|string|max:255',
        ]);

        $jadwal->update($request->only([
            'judul_rapat',
            'agenda',
            'tanggal',
            'waktu',
            'tempat',
            'jenis_rapat_id',
            'seksi_id',
            'penanggung_jawab',
        ]));

        return redirect()->route('rapat.jadwal.index')->with('success', 'Jadwal rapat berhasil diperbarui.');
    }

    // Hapus jadwal
    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('rapat.jadwal.index')->with('success', 'Jadwal rapat berhasil dihapus.');
    }
}
