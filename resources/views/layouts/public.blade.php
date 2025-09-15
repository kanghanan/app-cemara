<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{--<title>@yield('title') - E-Notulen Kemenag Rembang</title>--}}
    <title>{{ config('app.name', 'Cemara') }}</title>

     {{-- Bootstrap & Font --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"> --}}
    <link href="https://fonts.googleapis.com/css2?family=ABeeZee:wght@400;600&display=swap" rel="stylesheet">

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            /*font-family: 'Poppins', sans-serif;*/
            font-family: 'AbeeZee', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            margin: 0;
        }
    </style>

</head>
<body>
    {{-- Navbar --}}
    @include('components.navbar-public')

    {{-- Konten --}}
    <main class="container py-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footbar')
</body>
</html>