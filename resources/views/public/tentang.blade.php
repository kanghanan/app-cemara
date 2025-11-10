@extends('layouts.public')

@section('title', 'Tentang CEMARA')

@section('content')
<div class="container py-4">
    {{-- Heading sejajar dengan paragraf --}}
    <div class="px-md-2 px-lg-3">
        <h3 class="mb-4 fw-bold">Tentang CEMARA</h3>
    </div>

    {{-- Logo Cemara di tengah --}}
    <div class="text-center mb-4">
        <img src="{{ asset('images/logo-cemara.png') }}" alt="Logo CEMARA" height="80">
    </div>

    {{-- Paragraf tetap rata kiri --}}
    <div class="px-md-2 px-lg-3">
        <p>
            Aplikasi CEMARA atau Catatan Elektronik Manajemen Arsip adalah sistem pencatatan notulen rapat berbasis <em>website</em> yang dikembangkan untuk Kantor Kementerian Agama Kabupaten Rembang.
        </p>

        <p>
            Aplikasi ini bertujuan untuk mendukung digitalisasi birokrasi, meningkatkan efisiensi dokumentasi rapat, serta menjadi solusi untuk pengintegrasian proses pencatatan, penyimpanan, dan distribusi notulen rapat secara sistematis dan berbasis teknologi.
        </p>

        <p>
            Dirancang untuk mendukung multi-peran pengguna (<em>multiple role user</em>), aplikasi ini menyediakan fasilitas input data rapat secara lengkap dan menghasilkan dokumen notulen yang dapat diekspor dalam format resmi seperti PDF.
        </p>

        <p>
            Dikembangkan sebagai bagian dari aktualisasi Latsar CPNS, Aplikasi CEMARA mengusung prinsip profesional, mudah digunakan, dan <em>scalable</em>.
        </p>
    </div>
</div>
@endsection