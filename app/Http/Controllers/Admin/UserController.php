<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Menampilkan daftar semua user
    public function index()
    {
        $users = User::orderBy('name')->get(); // Ambil semua user, urut berdasarkan nama
        return view('admin.users.index', compact('users')); // Tampilkan ke view index
    }

    // Menampilkan form tambah user baru
    public function create()
    {
        return view('admin.users.create'); // Tampilkan form create user
    }

    // Menyimpan data user baru ke database
    public function store(Request $request)
    {
        // Validasi input form
        $request->validate([
            'name' => 'required|string|max:100', // Nama wajib diisi, maksimal 100 karakter
            'username' => 'required|string|max:50|unique:users,username', // Username wajib unik
            'password' => 'required|min:6|confirmed', // Password minimal 6 karakter dan harus dikonfirmasi
            'role' => 'required|in:admin,notulen,pimpinan', // Role harus salah satu dari tiga pilihan
        ]);

        // Simpan user ke database
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password), // Enkripsi password
            'role' => $request->role,
        ]);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    // Menampilkan form edit user
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user')); // Kirim data user ke form edit
    }

    // Menyimpan perubahan data user
    public function update(Request $request, User $user)
    {
        // Validasi input form edit
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id, // Username harus unik kecuali milik user sendiri
            'role' => 'required|in:admin,notulen,pimpinan',
        ]);

        // Update data user
        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
        ]);

        // Redirect kembali ke index dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    // Menghapus user dari database
    public function destroy(User $user)
    {
        $user->delete(); // Hapus user
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}