<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    // Default redirect (tidak dipakai karena kita override di authenticated())
    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // Login pakai username
    public function username()
    {
        return 'username';
    }

    // Redirect otomatis + flash message berdasarkan role
    protected function authenticated(Request $request, $user)
    {
        $role = $user->role;
        $seksi = $user->seksi;

        // Flash message selamat datang
        $request->session()->flash('welcome', match ($role) {
            'admin'     => 'Selamat datang, Admin!',
            'pimpinan'  => 'Selamat datang, Pimpinan!',
            'sekretaris'=> 'Selamat datang, Sekretaris!',
            'notulen'   => 'Halo Notulen!',
            'seksi'     => 'Halo Seksi ' . ($seksi ?? '-') . '!',
            default     => 'Selamat datang di aplikasi Cemara!',
        });

        // Semua role masuk ke dashboard
        return redirect()->route('dashboard');
    }
}