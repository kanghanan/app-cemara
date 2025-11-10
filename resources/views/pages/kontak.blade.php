@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
{{-- <div class="container py-4"> --}}
<div class="container"> 
    {{-- <div class="px-md-2 px-lg-3"> --}}
        {{-- Breadcrumb navigasi --}}
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">>Dashboard</li>
                <li class="breadcrumb-item active" aria-current="page">Kontak</li>
            </ol>
        </nav>

        <h3 class="mb-4 fw-bold">Kontak</h3>
        <p>
            Jika Anda memiliki pertanyaan, saran, atau kendala terkait penggunaan aplikasi CEMARA, silakan hubungi kami melalui informasi berikut:
        </p>

        <ul class="list-unstyled">
            <li><strong>Instansi :</strong> Kantor Kementerian Agama Kabupaten Rembang</li>
            <li><strong>Alamat :</strong> Jl. Pemuda KM. 04, Rembang, Jawa Tengah 59218</li>
            <li><strong>Telepon :</strong> (0295) 691016</li>
            <li><strong>Email :</strong> <a href="mailto:kemenag.rembang@gmail.com">kemenag.rembang@gmail.com</a></li>
            <li>
                <strong>Website :</strong>
                <a href="https://rembang.kemenag.go.id/" target="_blank" rel="noopener noreferrer">
                    www.kemenag.rembang.go.id
                </a>
            </li>
        </ul>
    </div>
</div>
@endsection
