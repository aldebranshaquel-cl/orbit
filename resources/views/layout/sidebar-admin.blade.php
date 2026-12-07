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
                    <a href="{{ route('admin.game.index') }}"
                    class="sidebar-menu-link {{ request()->routeIs('admin.game.*') ? 'active' : '' }}"
                    id="menu-game"
                    title="Data Game">
                        <i class="bi bi-controller"></i>
                        <span>Data Game</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.kategori.index') }}"
                    class="sidebar-menu-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
                    id="menu-kategori" title="Data Kategori">
                    <i class="bi bi-tags"></i>
                    <span>Data Kategori</span>
                    </a>
                </li>
                
            </ul>

        </div>
    </div>

    <div class="sidebar-profile-info">

        <div class="sidebar-profile-name">
            {{ Auth::user()->name }}
        </div>

        <div class="sidebar-profile-email">
            {{ Auth::user()->email }}
        </div>

    </div>

</div>