<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use App\Models\Seksi;

class ProfilController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('profil.index', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user();
        $daftarSeksi = Seksi::orderBy('nama')->get();

        return view('profil.edit', compact('user', 'daftarSeksi'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:100',
            'seksi_id' => 'nullable|exists:seksi,id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->seksi_id = $request->seksi_id;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updateFoto(Request $request)
    {
        $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:500', // 500KB
        ], [
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'photo.max' => 'Ukuran maksimal gambar adalah 500KB.',
        ]);

        $user = auth()->user();

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Crop & kompres gambar baru
            $image = Image::read($request->file('photo'))
                ->fit(300, 300)
                ->encode('jpg', 80);

            $filename = 'avatars/' . uniqid() . '.jpg';
            Storage::disk('public')->put($filename, $image);
            $user->photo = $filename;
        }

        $user->save();

        return redirect()->route('profil.edit')->with('status', 'Foto profil berhasil diperbarui.');
    }
}
