
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Orbit</title>

    <link rel="icon" href="{{ asset('assetsAdmin/images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/main.css') }}">

    @stack('styles')
</head>

<body>

    @include('layout.sidebar-admin')

    <div class="main-wrapper">

        <header class="navbar-custom">

            <div class="navbar-left">
                <div class="dropdown">
                    
                    <button class="navbar-profile-btn dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        id="profile-dropdown">

                        <span class="navbar-profile-name d-none d-md-inline">
                            {{ Auth::user()->name }}
                        </span>

                        <i class="bi bi-chevron-down navbar-profile-caret"></i>

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile"
                        aria-labelledby="profile-dropdown">

                        <li class="dropdown-header">
                            Halo, {{ Auth::user()->name }}
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person"></i> Profil Saya
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('user.beranda') }}">
                                <i class="bi bi-house"></i> Lihat Website
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <a class="dropdown-item text-danger"
                                    href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); this.closest('form').submit();">

                                    <i class="bi bi-box-arrow-right"></i> Logout

                                </a>
                            </form>
                        </li>

                    </ul>

                </div>

            </div>

        </header>

        <div class="page-header"></div>

        <div class="card p-4 border-light shadow-sm text-center">
            @yield('content')
        </div>

    </div>

    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/dashboard.js') }}"></script>

    @stack('scripts')

</body>
</html>
