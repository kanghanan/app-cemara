@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Akses</li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Pengguna</li>
        </ol>
    </nav>

    <div class="mb-4">
        <h4 class="fw-bold">Tambah Pengguna</h4>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        {{-- Nama dan Username --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label"><b>Nama Lengkap</b> <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ is_array(old('name')) ? '' : old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="username" class="form-label"><b>Username</b> <span class="text-danger">*</span></label>
                <input type="text" name="username" id="username"
                    class="form-control @error('username') is-invalid @enderror"
                    value="{{ is_array(old('username')) ? '' : old('username') }}" required>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Role dan Seksi/Gara --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="role" class="form-label"><b>Role</b> <span class="text-danger">*</span></label>
                <select name="role" id="role"
                        class="form-select @error('role') is-invalid @enderror" required>
                    <option value="">-- Pilih Role --</option>
                    @foreach (['admin','pimpinan','sekretaris','notulis','seksi','pegawai'] as $role)
                        @php $roleOld = old('role'); @endphp
                            <option value="{{ $role }}" {{ is_array($roleOld) ? '' : ($roleOld == $role ? 'selected' : '') }}>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="seksi_id" class="form-label"><b>Seksi/Gara (Opsional)</b></label>
                <select name="seksi_id" id="seksi_id"
                        class="form-select @error('seksi_id') is-invalid @enderror">
                    <option value="">-- Pilih Seksi/Gara --</option>
                    @foreach ($daftarSeksi as $seksi)
                        @php $seksiOld = old('seksi_id'); @endphp
                        <option value="{{ $seksi->id }}" {{ is_array($seksiOld) ? '' : ($seksiOld == $seksi->id ? 'selected' : '') }}>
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
                <label for="password" class="form-label"><b>Password</b> <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" name="password" id="password"
                        class="form-control @error('password') is-invalid @enderror" required>
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', 'toggleIcon')">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="password_confirmation" class="form-label"><b>Konfirmasi Password</b> <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror" required>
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
        <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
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
