@extends('layouts.app')

@section('title', 'Ubah Password')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Pengaturan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ganti Password</li>
        </ol>
    </nav>

    <h5 class="mb-3"><b>Ganti Password</b></h5>

    {{-- Notifikasi --}}
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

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
    <form method="POST" action="{{ route('password.change.update') }}">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="new_password" class="form-label"><b>Password Baru</b></label>
                <div class="input-group">
                    <input type="password" name="new_password" id="new_password" class="form-control" required>
                    <span class="input-group-text" onclick="togglePassword('new_password')" style="cursor: pointer;">
                        <i class="bi bi-eye" id="icon_new_password"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="new_password_confirmation" class="form-label"><b>Konfirmasi Password Baru</b></label>
                <div class="input-group">
                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" required>
                    <span class="input-group-text" onclick="togglePassword('new_password_confirmation')" style="cursor: pointer;">
                        <i class="bi bi-eye" id="icon_new_password_confirmation"></i>
                    </span>
                </div>
            </div>
        </div>
        <!-- <button type="submit" class="btn btn-primary btn-sm">Simpan</button> -->
        <button type="submit" class="btn btn-primary" style="font-size: 11px; padding: 4px 8px;">Simpan</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(id) {
    const input = document.getElementById(id);
    const icon = document.getElementById('icon_' + id);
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
