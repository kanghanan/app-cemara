<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm px-3 border-bottom">
    <div class="d-flex justify-content-between w-100 align-items-center">
    
        {{-- Kiri: Tombol toggle sidebar + Logo Cemara --}}
        <div class="d-flex align-items-center">
            {{-- Tombol toggle sidebar --}}
            {{--
            <button id="toggleSidebar" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-list"></i>
            </button> --}}

            {{-- Logo Cemara --}}
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('images/logo-cemara.png') }}" alt="Logo Cemara" height="32">
            </a>
        </div>
    
     
    {{-- <div class="container"> --}}
        {{-- Logo Cemara --}}
        {{-- <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('images/logo-cemara.png') }}" alt="Logo Cemara" height="32">
        </a> --}}

        <div class="d-flex">
            <a href="{{ route('login') }}" class="btn btn-success fs-6">Login</a>
        </div>
    </div>
</nav>