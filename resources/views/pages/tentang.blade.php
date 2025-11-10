@extends('layouts.app')

@section('title', 'Tentang Aplikasi')

@section('content')
{{-- <div class="container py-4"> --}}
<div class="container"> 
    {{-- <div class="px-md-2 px-lg-3"> --}}
        {{-- Breadcrumb navigasi --}}
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Dashboard</li>
                <li class="breadcrumb-item active" aria-current="page">Tentang</li>
            </ol>
        </nav>

        <h3 class="mb-4 fw-bold">Tentang CEMARA</h3>

        {{-- Logo Cemara di tengah --}}
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo-cemara.png') }}" alt="Logo CEMARA" height="80">
        </div>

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
