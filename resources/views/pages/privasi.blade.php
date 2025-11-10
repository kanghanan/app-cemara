@extends('layouts.app')

@section('title', 'Kebijakan Privasi')

@section('content')
{{-- <div class="container py-4"> --}}
<div class="container"> 
    {{-- <div class="px-md-2 px-lg-3"> --}}
        {{-- Breadcrumb navigasi --}}
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Dashboard</li>
                <li class="breadcrumb-item active" aria-current="page">Privasi</li>
            </ol>
        </nav>

        <h3 class="mb-4 fw-bold">Kebijakan Privasi</h3>
        <p>
            Aplikasi CEMARA menghormati dan menghargai privasi pengguna. Kami berkomitmen untuk menjaga kerahasiaan seluruh data yang Anda input ke dalam sistem ini.
        </p>
        <p>
            Data notulen, akun, serta informasi login seperti <em>username</em> dan <em>password</em> dienkripsi dan disimpan secara aman. Data tersebut hanya digunakan untuk keperluan dokumentasi dan operasional internal instansi, serta tidak akan dibagikan kepada pihak ketiga tanpa izin resmi.
        </p>
        <p>
            Setiap aktivitas login dan input akan dicatat untuk keperluan audit dan keamanan. Pengguna bertanggung jawab menjaga kerahasiaan akun masing-masing.
        </p>
        <p>
            Dengan menggunakan aplikasi ini, pengguna dianggap telah menyetujui kebijakan privasi yang berlaku. Jika Anda memiliki pertanyaan terkait privasi, silakan hubungi kami melalui laman yang tersedia.
        </p>
    </div>
</div>
@endsection
