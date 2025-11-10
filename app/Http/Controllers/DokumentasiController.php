<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use Illuminate\Support\Facades\Storage;

class DokumentasiController extends Controller
{
    public function destroy(Dokumentasi $dokumentasi)
    {
        // Hapus file dari storage
        Storage::disk('public')->delete($dokumentasi->path);

        // Hapus record dari database
        $dokumentasi->delete();

        return back()->with('success', 'Foto dokumentasi berhasil dihapus.');
    }
}
