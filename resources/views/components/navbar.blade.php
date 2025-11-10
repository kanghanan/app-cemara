<nav class="navbar navbar-expand-md bg-white shadow-sm border-bottom px-3" style="height: 56px;">
    <div class="container-fluid d-flex justify-content-between align-items-center">

        {{-- Kiri: Tombol toggle sidebar + Logo Cemara --}}
        <div class="d-flex align-items-center">
            <!-- <button id="toggleSidebar" class="btn btn-sm btn-outline-secondary me-3 d-none d-md-inline">
                <i class="bi bi-list"></i>
            </button> -->

            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('images/logo-cemara.png') }}" alt="Logo Cemara" height="32" class="me-2">
            </a>
        </div>

        {{-- Kanan: Profil user --}}
        <div class="d-flex align-items-center">
            @guest
                <a class="btn btn-outline-primary fs-6" href="{{ route('login') }}">Login</a>
            @else
                <div class="dropdown">
                    <a id="userDropdown" class="btn dropdown-toggle d-flex align-items-center" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ Auth::user()->photo 
                            ? asset('storage/' . Auth::user()->photo) 
                            : asset('images/default-avatar.png') }}" 
                            alt="Profil" class="rounded-circle me-2" width="32" height="32">
                        <span class="fs-7">Halo, {{ Auth::user()->name }}</span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end fs-6" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="{{ route('profil') }}">Lihat Profil</a></li>
                        <li><a class="dropdown-item" href="{{ route('password.change') }}">Ganti Password</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                        </li>
                    </ul>
                </div>
            @endguest
        </div>
    </div>
</nav>
