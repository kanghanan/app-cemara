@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h4 class="fw-bold">Profil Saya</h4>
    
    <!-- Foto Profil di Tengah -->
    <img src="{{ Auth::user()->photo 
        ? asset('storage/' . Auth::user()->photo) 
        : asset('images/default-avatar.png') }}" 
        alt="Foto Profil" class="rounded-circle border shadow-sm mt-3" 
        width="120" height="120" style="object-fit: cover;">
</div>

<!-- Tabel Informasi -->
<div class="row justify-content-center">
    <div class="col-md-6">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th style="width: 150px;">Nama</th>
                    <td>{{ Auth::user()->name }}</td>
                </tr>
                <tr>
                    <th>Unit Kerja</th>
                    <td>{{ Auth::user()->seksi ?? '-' }}</td>
                </tr>
            </tbody>
        </table>

        <div class="text-end">
            <a href="{{ route('profil.edit') }}" class="btn btn-primary">Edit Profil</a>
        </div>
    </div>
</div>
@endsection