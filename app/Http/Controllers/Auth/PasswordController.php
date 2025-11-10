<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    // Menampilkan form ubah password
    public function change()
    {
        return view('auth.password.change');
    }

    // Proses ubah password user yang sedang login
    public function update(Request $request)
    {
        // Validasi input
        $request->validate([
            'new_password' => ['required', 'confirmed', 'min:6'],
        ], [
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
            'new_password.min' => 'Password minimal 6 karakter.',
        ]);

        // Ambil user yang sedang login
        $user = Auth::user();

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        // Redirect dengan notifikasi
        return redirect()->route('password.change')->with('status', 'Password berhasil diubah.');
    }
}