@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Akses</li>
            <li class="breadcrumb-item active" aria-current="page">Edit Pengguna</li>
        </ol>
    </nav>

    {{-- Judul --}}
    <h4 class="fw-bold mb-4">Edit User: {{ $user->name }}</h4>

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        {{-- Nama & Username --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label"><b>Nama Lengkap</b> <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="username" class="form-label"><b>Username</b> <span class="text-danger">*</span></label>
                <input type="text" name="username" id="username"
                    class="form-control @error('username') is-invalid @enderror"
                    value="{{ old('username', $user->username) }}" required>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Role & Seksi --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="role" class="form-label"><b>Role</b> <span class="text-danger">*</span></label>
                <select name="role" id="role"
                        class="form-select @error('role') is-invalid @enderror" required>
                    @foreach (['admin','pimpinan','sekretaris','notulis','seksi','pegawai'] as $role)
                        <option value="{{ $role }}" {{ old('role', $user->role) === $role ? 'selected' : '' }}>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="seksi_id" class="form-label"><b>Seksi/Gara</b></label>
                <select name="seksi_id" id="seksi_id"
                        class="form-select @error('seksi_id') is-invalid @enderror">
                    <option value="">-- Tidak Ditentukan --</option>
                    @foreach ($daftarSeksi as $seksi)
                        <option value="{{ $seksi->id }}" {{ old('seksi_id', $user->seksi_id) == $seksi->id ? 'selected' : '' }}>
                            {{ $seksi->nama }}
                        </option>
                    @endforeach
                </select>
                @error('seksi_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Password & Konfirmasi --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label"><b>Reset Password (Opsional)</b></label>
                <div class="input-group">
                    <input type="password" name="password" id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Kosongkan jika tidak diubah">
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', 'toggleIconPassword')">
                        <i class="bi bi-eye" id="toggleIconPassword"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="password_confirmation" class="form-label"><b>Konfirmasi Password</b></label>
                <div class="input-group">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        placeholder="Ulangi password baru">
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password_confirmation', 'toggleIconConfirm')">
                        <i class="bi bi-eye" id="toggleIconConfirm"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Tombol --}}
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
@endpush
