<footer class="container-fluid py-3 border-top fixed-bottom bg-light" style="z-index: 1030;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center px-3">
        <div class="text-muted small text-center text-md-start">
            &copy; {{ date('Y') }} <a href="https://rembang.kemenag.go.id"> Kementerian Agama Kabupaten Rembang</a>
        </div>
        <div class="text-muted small text-center text-md-end">
            <a href="{{ route('tentang') }}" class="text-decoration-none me-2">Tentang</a>
            <a href="{{ route('kontak') }}" class="text-decoration-none me-2">Kontak</a>
            <a href="{{ route('privasi') }}" class="text-decoration-none me-2">Privasi</a>
        </div>
    </div>
</footer