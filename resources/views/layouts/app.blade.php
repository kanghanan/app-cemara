<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Cemara') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Ikon Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Cropper gambar -->
    <link href="https://cdn.jsdelivr.net/npm/cropperjs@1.5.13/dist/cropper.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.5.13/dist/cropper.min.js"></script>
</head>
<body class="d-flex flex-column min-vh-100">
    {{-- Navbar Cemara --}}
    @include('components.navbar') {{-- Collapse di dalam komponen ini sudah kamu nonaktifkan --}}

    <div class="d-flex flex-grow-1">
        {{-- Sidebar --}}
        <div id="sidebar" style="width: 220px;">
            @include('components.sidebar')
        </div>

        {{-- Konten + Footer --}}
        <div class="d-flex flex-column flex-grow-1">
            <main class="flex-grow-1 py-4 px-3">
                @if (Request::is('login'))
                    @yield('content')
                @else
                    <div class="container">
                        @yield('content')
                    </div>
                @endif
            </main>

            {{-- Footer --}}
            @include('components.footbar')
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleSidebar');
            const labels = document.querySelectorAll('.sidebar-label');
            const body = document.body;

            function updateSidebarState() {
                const collapsed = sidebar.classList.contains('collapsed');
                labels.forEach(label => label.style.display = collapsed ? 'none' : 'inline');
                body.classList.toggle('sidebar-collapsed', collapsed);
                body.classList.toggle('sidebar-expanded', !collapsed);
            }

            const savedState = localStorage.getItem('sidebarState');
            if (savedState === 'collapsed') {
                sidebar.classList.add('collapsed');
                sidebar.classList.remove('expanded');
            } else {
                sidebar.classList.add('expanded');
                sidebar.classList.remove('collapsed');
            }
            updateSidebarState();

            toggleBtn.addEventListener('click', function () {
                sidebar.classList.toggle('collapsed');
                sidebar.classList.toggle('expanded');
                updateSidebarState();
                localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'expanded');
            });

            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(el => new bootstrap.Tooltip(el));
        });
    </script>
</body>
</html>