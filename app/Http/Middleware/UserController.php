<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Symfony\Component\HttpFoundation\Response;

class UserController
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'role' => 'required',
            'seksi_id' => 'nullable|string',
            'password' => 'nullable|string|min:6',
        ]);

        // Ambil user
        $user = User::findOrFail($id);

        // Siapkan data untuk update
        $data = [
            'role'     => $request->role,
            'seksi_id' => $request->seksi,
        ];

        // Jika password diisi, hash dan simpan
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        // Simpan perubahan
        $user->update($data);

        // Logging aktivitas admin
        ActivityLog::create([
            'admin_id' => auth()->id(),
            'user_id' => $user->id,
            'action' => 'edit_user',
            'description' => 'Admin mengubah user: ' . $user->name .
                ' | Role: ' . $request->role .
                ' | Seksi: ' . ($request->seksi ?? '-') .
                ($request->filled('password') ? ' | Password direset' : ''),
        ]);
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }
}
