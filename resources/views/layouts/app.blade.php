<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cemara</title>

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=ABeeZee&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    
    @stack('styles')
</head>
<body class="sidebar-expanded">
  
  {{-- Navbar --}}
  @include('components.navbar')

  {{-- Sidebar --}}
  @include('components.sidebar')

  {{-- Konten Utama --}}
  <div class="main-wrapper">
    <main class="content-area">
      <div class="container-fluid">
        @yield('content')
      </div>
    </main>

    {{-- Footer --}}
    @include('components.footbar')
  </div>

  {{-- Script Toggle Sidebar --}}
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

      if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
          sidebar.classList.toggle('collapsed');
          sidebar.classList.toggle('expanded');
          updateSidebarState();
          localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'expanded');
        });
      }
    });
  </script>
  @stack('scripts')
</body>
</html>