@extends('layouts.login')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-4" style="width: 420px; border-radius: 12px;">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo-kemenag.png') }}" alt="Logo E-Notulen Kemenag Rembang" style="height: 60px;">
            <h5 class="mt-2 text-success fw-bold">E-Notulen Kemenag Rembang</h5>
            <small class="text-muted">Silakan login untuk melanjutkan</small>
        </div>

        {{-- Global error feedback --}}
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input id="username" type="text"
                       class="form-control @error('username') is-invalid @enderror"
                       name="username" value="{{ old('username') }}" required autofocus>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <div class="form-check mt-2">
                    <input type="checkbox" class="form-check-input" onclick="togglePassword()" id="showPassword">
                    <label class="form-check-label" for="showPassword">Lihat Password</label>
                </div>
            </div>

            <!-- untuk checkbox ingat saya
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="remember"
                       {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Ingat Saya</label>
            </div> -->

            <button type="submit" class="btn btn-success w-100">LOGIN</button>

            <!-- untuk tombol reset password
            @if (Route::has('password.request'))
                <div class="text-center mt-3">
                    <a class="text-decoration-none" href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                </div>
            @endif -->

            <p class="text-muted text-center mt-3" style="font-size: 0.9rem;">
                Ada masalah login? Silakan hubungi admin
            </p>
        </form>

        <div class="text-center mt-4 text-muted" style="font-size: 0.85rem;">
            © {{ date('Y') }} Kementerian Agama Kabupaten Rembang<br>
            <a href="{{ route('tentang') }}" class="text-decoration-none me-2">Tentang</a>
            <a href="{{ route('kontak') }}" class="text-decoration-none me-2">Kontak</a>
            <a href="{{ route('privasi') }}" class="text-decoration-none">Privasi</a>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    input.type = input.type === "password" ? "text" : "password";
}
</script>
@endsection