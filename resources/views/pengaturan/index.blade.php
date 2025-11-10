@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h4 class="fw-bold">Pengaturan</h4>
        <p class="text-muted">Kelola preferensi dan konfigurasi tampilan akun Anda di sistem <strong>Cemara</strong>.</p>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title"><b>Ukuran Teks</b></h5>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="toggleFont">
                    <label class="form-check-label" for="toggleFont">Gunakan teks besar</label>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><b>Mode Tampilan</b></h5>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="toggleTheme">
                    <label class="form-check-label" for="toggleTheme">Mode Gelap</label>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Font size toggle
    document.getElementById('toggleFont').addEventListener('change', function () {
        const size = this.checked ? 'large' : 'normal';
        document.body.classList.toggle('text-lg', size === 'large');
        localStorage.setItem('fontSize', size);

        // Kirim ke server
        fetch('/pengaturan/update-preferensi', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                fontSize: size,
                theme: localStorage.getItem('theme')
            })
        });
    });

    // Theme toggle
    document.getElementById('toggleTheme').addEventListener('change', function () {
        const theme = this.checked ? 'dark' : 'light';
        document.body.classList.toggle('bg-dark', theme === 'dark');
        document.body.classList.toggle('text-white', theme === 'dark');
        localStorage.setItem('theme', theme);

        // Kirim ke server
        fetch('/pengaturan/update-preferensi', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                fontSize: localStorage.getItem('fontSize'),
                theme: theme
            })
        });
    });

    // Apply saved preferences on load
    window.addEventListener('DOMContentLoaded', function () {
        const fontSize = localStorage.getItem('fontSize');
        const theme = localStorage.getItem('theme');

        if (fontSize === 'large') {
            document.body.classList.add('text-lg');
            document.getElementById('toggleFont').checked = true;
            document.getElementById('toggleFont').dispatchEvent(new Event('change'));
        }

        if (theme === 'dark') {
            document.body.classList.add('bg-dark', 'text-white');
            document.getElementById('toggleTheme').checked = true;
            document.getElementById('toggleTheme').dispatchEvent(new Event('change'));
        }
    });
</script>
@endsection
