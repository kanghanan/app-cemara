@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Akun</li>
            <li class="breadcrumb-item active" aria-current="page">Profil Saya</li>
        </ol>
    </nav>

    <h4 class="fw-bold mb-4">Profil Saya</h4>

    {{-- Foto Profil di Tengah --}}
    <div class="d-flex justify-content-center mb-4">
        <img src="{{ Auth::user()->photo 
            ? asset('storage/' . Auth::user()->photo) 
            : asset('images/default-avatar.png') }}" 
            alt="Foto Profil" class="rounded-circle border shadow-sm"
            width="120" height="120" style="object-fit: cover;">
    </div>

    {{-- Tabel Informasi --}}
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="width: 150px;">Nama</th>
                        <td>{{ Auth::user()->name }}</td>
                    </tr>
                    <tr>
                        <th>Seksi/Gara</th>
                        <td>{{ optional(Auth::user()->seksi)->nama ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="text-end">
                <a href="{{ route('profil.edit') }}" class="btn btn-primary">Edit Profil</a>
            </div>
        </div>
    </div>
</div>
@endsection
