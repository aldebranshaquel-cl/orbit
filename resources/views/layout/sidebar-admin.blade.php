<div class="sidebar-wrapper" id="sidebar">

    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <span>Admin Orbit</span>
    </a>

    <div class="flex-grow-1 overflow-y-auto">
        <div class="sidebar-menu-section">

            <div class="sidebar-menu-title">Menu</div>

            <ul class="sidebar-menu-list">

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                       id="menu-overview"
                       title="Dashboard">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.data-game') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.data-game') ? 'active' : '' }}"
                       id="menu-game"
                       title="Data Game">
                        <i class="bi bi-controller"></i>
                        <span>Data Game</span>
                    </a>
                </li>

            </ul>

        </div>
    </div>

</div>