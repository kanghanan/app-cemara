@php
    $menus = config('sidebar'); //memanggil menu sidebar di config
@endphp

<aside id="sidebar" class="sidebar expanded bg-light border-end vh-100 position-fixed">
    <div class="p-3">
        <ul class="nav flex-column">
            @foreach ($menus as $menu)
                @if (in_array(auth()->user()->role, $menu['roles']))
                    @if (isset($menu['submenu']))
                        {{-- Menu dengan submenu --}}
                        <li class="nav-item">
                            <a class="nav-link text-black d-flex align-items-center justify-content-between"
                               data-bs-toggle="collapse" href="#submenu-{{ Str::slug($menu['label']) }}" role="button"
                               aria-expanded="{{ \App\Helpers\SidebarHelper::isActiveGroup(array_column($menu['submenu'], 'route')) ? 'true' : 'false' }}"
                               aria-controls="submenu-{{ Str::slug($menu['label']) }}">
                                <div class="d-flex align-items-center">
                                    <i class="bi {{ $menu['icon'] }} fs-5"></i>
                                    <span class="ms-2 sidebar-label">{{ $menu['label'] }}</span>
                                </div>
                                <div class="chevron-wrapper">
                                    <i class="bi bi-chevron-down fs-6"></i>
                                </div>
                            </a>
                            <div class="collapse ps-4 {{ \App\Helpers\SidebarHelper::isActiveGroup(array_column($menu['submenu'], 'route')) ? 'show' : '' }}"
                                 id="submenu-{{ Str::slug($menu['label']) }}">
                                <ul class="nav flex-column">
                                    @foreach ($menu['submenu'] as $sub)
                                        <li class="nav-item">
                                            <a href="{{ route($sub['route']) }}"
                                               class="nav-link text-black d-flex align-items-center {{ \App\Helpers\SidebarHelper::isActive($sub['route']) }}">
                                                <i class="bi {{ $sub['icon'] }} fs-5"></i>
                                                <span class="ms-2 sidebar-label">{{ $sub['label'] }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @else
                        {{-- Menu tanpa submenu --}}
                        <li class="nav-item">
                            <a href="{{ route($menu['route']) }}"
                               class="nav-link text-black d-flex align-items-center {{ \App\Helpers\SidebarHelper::isActive($menu['route']) }}">
                                <i class="bi {{ $menu['icon'] }} fs-5"></i>
                                <span class="ms-2 sidebar-label">{{ $menu['label'] }}</span>
                            </a>
                        </li>
                    @endif
                @endif
            @endforeach

            {{-- Logout --}}
            <li class="nav-item mt-3">
                <a href="{{ route('logout') }}" class="nav-link d-flex align-items-center text-danger"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                    <span class="ms-2 sidebar-label">Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
</aside>