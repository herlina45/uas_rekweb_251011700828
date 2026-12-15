<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PIXELAB — Creative Digital Skills Academy')</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pixelab.css') }}">
</head>

<body class="px-body d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark px-navbar py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="px-brand-badge">PIXELAB</span>
                <span class="fw-bold small text-light d-none d-sm-inline">Creative Digital Skills Academy</span>
            </a>
            <button class="navbar-toggler border-light" type="button" data-bs-toggle="collapse" data-bs-target="#pxNavMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="pxNavMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold text-warning' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('katalog.*') ? 'active fw-bold text-warning' : '' }}" href="{{ route('katalog.index') }}">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active fw-bold text-warning' : '' }}" href="{{ route('about') }}">About</a></li>
                    @php
                    $isAdminLoggedIn = auth()->check() && auth()->user()->role === 'admin';
                    @endphp
                    <li class="nav-item ms-lg-2">
                        <a
                            class="btn px-btn-lime btn-sm px-3"
                            href="{{ $isAdminLoggedIn ? route('admin.dashboard') : route('login') }}">
                            {{ $isAdminLoggedIn ? 'Admin Dashboard' : 'Admin Login' }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="px-footer py-4 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <span class="fw-bold" style="color: #D5FF45;">PIXELAB</span> — "Make Your Ideas Take Shape."
                <span class="d-block small text-light mt-1">Herlina Triansah • NIM 251011700828</span>
            </div>
            <div class="small px-muted">
                Fictional Guest Mentors for academic demonstration only.
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/pixelab.js') }}"></script>
    @stack('scripts')
</body>

</html>