<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — PIXELAB')</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/datatables/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pixelab.css') }}">
</head>

<body class="px-body d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark px-navbar py-3">
        <div class="container-fluid px-lg-4">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">
                <span class="px-brand-badge">PIXELAB</span>
                <span class="fw-bold small text-light">ADMIN PANEL</span>
            </a>
            <button class="navbar-toggler border-light" type="button" data-bs-toggle="collapse" data-bs-target="#pxAdminNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="pxAdminNav">
                <ul class="navbar-nav me-auto gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold text-warning' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.pelatihans.*') ? 'active fw-bold text-warning' : '' }}" href="{{ route('admin.pelatihans.index') }}">Data Pelatihan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}" target="_blank">Lihat Publik</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
                    <span class="small text-light">{{ auth()->user()->name ?? auth()->user()->username }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm px-btn-lime">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4">
        <div class="container-fluid px-lg-4">
            @if(session('success'))
            <div class="alert alert-success border-2 border-dark">{{ session('success') }}</div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger border-2 border-dark">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="px-footer py-3 mt-auto">
        <div class="container-fluid px-lg-4 d-flex flex-column flex-sm-row justify-content-between gap-1 small">
            <span>PIXELAB — "Make Your Ideas Take Shape."</span>
            <span class="px-muted">Herlina Triansah — NIM 251011700828</span>
        </div>
    </footer>   

    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/datatables/dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/js/pixelab.js') }}"></script>
    @stack('scripts')
</body>

</html>