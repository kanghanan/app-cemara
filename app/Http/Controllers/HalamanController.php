<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HalamanController extends Controller
{
    public function tentang()
    {
        return view(Auth::check() ? 'pages.tentang' : 'public.tentang');
    }

    public function kontak()
    {
        return view(Auth::check() ? 'pages.kontak' : 'public.kontak');
    }

    public function privasi()
    {
        return view(Auth::check() ? 'pages.privasi' : 'public.privasi');
    }
}