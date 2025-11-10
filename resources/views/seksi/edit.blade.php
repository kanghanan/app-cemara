@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Manajemen Akses</a></li>
            <li class="breadcrumb-item"><a href="{{ route('seksi.index') }}">Kelola Seksi</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Seksi</li>
        </ol>
    </nav>

    <h4 class="mb-4"><b>Edit Seksi/Gara</b></h4>

    <form method="POST" action="{{ route('seksi.update', $seksi->id) }}">
        @csrf
        @method('PUT')

        {{-- Nama Seksi --}}
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Seksi/Gara</label>
            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $seksi->nama) }}" required>
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Deskripsi Seksi --}}
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi Seksi/Gara</label>
            <textarea name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $seksi->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nama Pejabat Kasi --}}
        <div class="mb-3">
            <label for="kasi" class="form-label">Nama Pejabat</label>
            <input type="text" name="kasi" class="form-control @error('kasi') is-invalid @enderror" value="{{ old('kasi', $seksi->kasi) }}">
            @error('kasi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- NIP Pejabat Kasi --}}
        <div class="mb-3">
            <label for="nip" class="form-label">NIP Pejabat</label>
            <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip', $seksi->nip) }}">
            @error('nip')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="d-flex justify-content-end">
            <a href="{{ route('seksi.index') }}" class="btn btn-secondary me-2">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection
