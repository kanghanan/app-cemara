@php
    use App\Helpers\SidebarHelper;
    use Illuminate\Support\Str;

    $menus = config('sidebar');
@endphp

<aside id="sidebar" class="sidebar expanded bg-white border-end">
    <div class="sidebar-inner p-3">
        <ul class="nav flex-column sidebar-nav">
            @foreach ($menus as $menu)
                @continue(!auth()->check() || !in_array(auth()->user()->role, $menu['roles'] ?? []))

                @php
                    $menuId = 'submenu-' . Str::slug($menu['label'], '-');
                    $hasSubmenu = !empty($menu['submenu']) && is_array($menu['submenu']);

                    // Filter submenu berdasarkan role
                    $filteredSubmenu = $hasSubmenu
                        ? array_filter($menu['submenu'], fn($sub) =>
                            Route::has($sub['route']) &&
                            in_array(auth()->user()->role, $sub['roles'] ?? [])
                        )
                        : [];

                    $isGroupActive = $hasSubmenu
                        ? SidebarHelper::isActiveGroup(array_column($filteredSubmenu, 'route'))
                        : SidebarHelper::isActive($menu['route'] ?? '');
                @endphp

                {{-- Tampilkan menu jika ada route langsung atau submenu yang lolos filter --}}
                @if (!$hasSubmenu || count($filteredSubmenu) > 0)
                    <li class="nav-item">
                        @if ($hasSubmenu)
                            {{-- MAIN MENU GROUP --}}
                            <a class="nav-link main-menu d-flex justify-content-between align-items-center {{ $isGroupActive ? 'active' : '' }}"
                               data-bs-toggle="collapse" href="#{{ $menuId }}" role="button"
                               aria-expanded="{{ $isGroupActive ? 'true' : 'false' }}"
                               aria-controls="{{ $menuId }}">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi {{ $menu['icon'] }}"></i>
                                    <span class="sidebar-label">{{ $menu['label'] }}</span>
                                </div>
                                <i class="bi bi-chevron-down"></i>
                            </a>

                            {{-- SUBMENU --}}
                            <div class="collapse {{ $isGroupActive ? 'show' : '' }}" id="{{ $menuId }}">
                                <ul class="nav flex-column sidebar-subnav ps-3 pt-1">
                                    @foreach ($filteredSubmenu as $sub)
                                        <li class="nav-item">
                                            <a href="{{ route($sub['route']) }}"
                                               class="nav-link submenu-link d-flex align-items-center {{ SidebarHelper::isActive($sub['route']) }}">
                                                <i class="bi {{ $sub['icon'] }}"></i>
                                                <span class="ms-2 sidebar-label">{{ $sub['label'] }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @elseif(isset($menu['route']) && Route::has($menu['route']))
                            {{-- MAIN MENU SINGLE --}}
                            <a href="{{ route($menu['route']) }}"
                               class="nav-link main-menu d-flex align-items-center {{ SidebarHelper::isActive($menu['route']) }}">
                                <i class="bi {{ $menu['icon'] }}"></i>
                                <span class="ms-2 sidebar-label">{{ $menu['label'] }}</span>
                            </a>
                        @endif
                    </li>
                @endif
            @endforeach

            {{-- Logout --}}
            <li class="nav-item mt-4">
                <a href="{{ route('logout') }}" class="nav-link d-flex align-items-center text-danger"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="ms-2 sidebar-label">Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
</aside>
