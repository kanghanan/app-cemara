<?php

namespace App\Http\Controllers;

use App\Models\Seksi;
use Illuminate\Http\Request;

class SeksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Seksi::query();

        if ($request->filled('q')) {
            $query->where('nama', 'like', '%' . $request->q . '%');
        }

        $daftarSeksi = $query->orderBy('nama')->paginate(10);

        return view('seksi.index', compact('daftarSeksi'));
    }

    public function create()
    {
        return view('seksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:seksi,nama',
            'deskripsi' => 'nullable|string|max:1000',
            'kasi' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:20',
        ]);

        Seksi::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'kasi' => $request->kasi,
            'nip' => $request->nip,
        ]);

        return redirect()->route('seksi.index')->with('success', 'Seksi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $seksi = Seksi::findOrFail($id);
        return view('seksi.edit', compact('seksi'));
    }

    public function update(Request $request, $id)
    {
        $seksi = Seksi::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255|unique:seksi,nama,' . $seksi->id,
            'deskripsi' => 'nullable|string|max:1000',
            'kasi' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:20',
        ]);

        $seksi->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'kasi' => $request->kasi,
            'nip' => $request->nip,
        ]);

        return redirect()->route('seksi.index')->with('success', 'Seksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $seksi = Seksi::findOrFail($id);
        $seksi->delete();

        return redirect()->route('seksi.index')->with('success', 'Seksi berhasil dihapus.');
    }
}
