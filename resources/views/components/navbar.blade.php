<!-- Navbar utama -->
<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm px-3 border-bottom">
    <div class="d-flex justify-content-between w-100 align-items-center">

        {{-- Kiri: Tombol toggle sidebar + Logo Cemara --}}
        <div class="d-flex align-items-center">
            {{-- Tombol toggle sidebar --}}
            <button id="toggleSidebar" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-list"></i>
            </button>

            {{-- Logo Cemara --}}
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('images/logo-cemara.png') }}" alt="Logo Cemara" height="32">
            </a>
        </div>

        {{-- Tombol toggle untuk tampilan mobile (DICOMMENT) --}}
        {{--
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>
        --}}

        {{-- Kanan: Profil user (Tanpa collapse) --}}
        <div class="navbar-collapse justify-content-end" id="navbarSupportedContent">
            <ul class="navbar-nav">
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a id="userDropdown" class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ Auth::user()->photo 
                                ? asset('storage/' . Auth::user()->photo) 
                                : asset('images/default-avatar.png') }}" 
                                alt="Profil" class="rounded-circle me-2" width="32">
                            <span>Halo, {{ Auth::user()->name }}</span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="{{ route('profil') }}">
                                Lihat Profil
                            </a>
                            <a class="dropdown-item" href="{{ route('password.change') }}">
                                Ubah Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>