<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Orbit Game')</title>

    <link rel="stylesheet" href="{{ asset('assetsUser/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @stack('styles')
</head>

<body>

<div id="navigation" class="navbar-light bg-faded site-navigation">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">

            <!-- MENU KIRI -->
            <nav id="main-menu">
                <ul>
                    <li>
                        <a href="{{ route('user.beranda') }}">TOKO</a>
                    </li>
                    <li>
                        <a href="{{ route('user.katalog-game') }}">PERPUSTAKAAN</a>
                    </li>
                </ul>
            </nav>

            <!-- MENU KANAN -->
            <div class="d-flex align-items-center gap-3">
                <a href="#" class="header-btn">Sign In</a>
                <a href="#" class="btn_one">Sign Up</a>
            </div>

        </div>
    </div>
</div>

@yield('content')

</body>
</html>