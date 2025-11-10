@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Akses</a></li>
            <!-- <li class="breadcrumb-item"><a href="{{ route('user.index') }}">Manajemen User</a></li> -->
            <li class="breadcrumb-item active" aria-current="page">Tambah User</li>
        </ol>
    </nav>

    <h4 class="mb-4"><b>Tambah User</b></h4>

    <form method="POST" action="{{ route('user.store') }}">
        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Username --}}
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Role --}}
        <div class="mb-3">
            <label for="role" class="form-label">Peran</label>
            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                <option value="">-- Pilih Peran --</option>
                @foreach ($roles as $role)
                    <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Seksi --}}
        <div class="mb-3">
            <label for="seksi" class="form-label">Seksi (Opsional)</label>
            <select name="seksi" class="form-select @error('seksi') is-invalid @enderror">
                <option value="">-- Pilih Seksi --</option>
                @foreach ($daftarSeksi as $seksi)
                    <option value="{{ $seksi->nama }}" {{ old('seksi') == $seksi->nama ? 'selected' : '' }}>{{ $seksi->nama }}</option>
                @endforeach
            </select>
            @error('seksi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password dan konfirmasi password--}}
        <div class="row">
            <div class="col-md-6 mb-3 position-relative">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                    <span class="input-group-text" onclick="togglePassword('password', this)" style="cursor:pointer;">
                        <i class="fa-solid fa-eye"></i>
                    </span>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3 position-relative">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                    <span class="input-group-text" onclick="togglePassword('password_confirmation', this)" style="cursor:pointer;">
                        <i class="fa-solid fa-eye"></i>
                    </span>
                </div>
            </div>
        </div>

        <!-- {{-- Konfirmasi Password --}}
        <div class="mb-3 position-relative">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <div class="input-group">
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                <span class="input-group-text" onclick="togglePassword('password_confirmation', this)" style="cursor:pointer;">
                    <i class="fa-solid fa-eye"></i>
                </span>
            </div>
        </div> -->

        {{-- Tombol --}}
        <div class="d-flex justify-content-end">
            <a href="{{ route('user.index') }}" class="btn btn-secondary me-2">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>

{{-- Script Toggle Password --}}
<script>
    function togglePassword(id, el) {
        const input = document.getElementById(id);
        const icon = el.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
