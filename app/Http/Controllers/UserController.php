<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Seksi;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Tampilkan daftar user dengan pencarian
    public function index(Request $request)
    {
        $query = User::with('seksi');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('username', 'like', '%' . $request->q . '%')
                  ->orWhere('role', 'like', '%' . $request->q . '%')
                  ->orWhereHas('seksi', function ($sub) use ($request) {
                      $sub->where('nama', 'like', '%' . $request->q . '%');
                  });
            });
        }

        $users = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    // Form tambah user
    public function create()
    {
        $daftarSeksi = Seksi::orderBy('nama')->get();
        $roles = ['admin', 'pimpinan', 'sekretaris', 'notulis', 'seksi', 'pegawai'];

        return view('admin.users.create', compact('daftarSeksi', 'roles'));
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'role'     => 'required|in:admin,pimpinan,sekretaris,notulis,seksi,pegawai',
            'seksi_id' => 'nullable|exists:seksi,id',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $data = $request->only(['name', 'username', 'role', 'seksi_id']);
        $data['password'] = Hash::make($request->password);

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    // Form edit user
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $daftarSeksi = Seksi::orderBy('nama')->get();
        $roles = ['admin', 'pimpinan', 'sekretaris', 'notulis', 'seksi', 'pegawai'];

        return view('admin.users.edit', compact('user', 'daftarSeksi', 'roles'));
    }

    // Update data user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'role'     => 'required|in:admin,pimpinan,sekretaris,notulis,seksi,pegawai',
            'seksi_id' => 'nullable|exists:seksi,id',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = $request->only(['name', 'username', 'role', 'seksi_id']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    // Hapus user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}
