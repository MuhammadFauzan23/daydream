<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Daydream</title>
    <meta name="theme-color" content="#142b39">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/daydream-mark.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <img class="brand-icon" src="{{ asset('images/daydream-mark.svg') }}" alt="">
            <span class="brand-wordmark">Day<span>dream</span></span>
        </a>

        <div class="nav-label">Ringkasan</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>

        <div class="nav-label">Pencatatan</div>
        <a class="nav-link {{ request()->routeIs('accounts.*') ? 'active' : '' }}" href="{{ route('accounts.index') }}">
            <i class="bi bi-journal-bookmark"></i> Daftar Akun
        </a>
        <a class="nav-link {{ request()->routeIs('journals.*') ? 'active' : '' }}" href="{{ route('journals.index') }}">
            <i class="bi bi-receipt"></i> Jurnal Umum
        </a>

        <div class="nav-label">Laporan Keuangan</div>
        <a class="nav-link {{ request()->routeIs('reports.ledger') ? 'active' : '' }}" href="{{ route('reports.ledger') }}">
            <i class="bi bi-book"></i> Buku Besar
        </a>
        <a class="nav-link {{ request()->routeIs('reports.trial') ? 'active' : '' }}" href="{{ route('reports.trial') }}">
            <i class="bi bi-calculator"></i> Neraca Saldo
        </a>
        <a class="nav-link {{ request()->routeIs('reports.income') ? 'active' : '' }}" href="{{ route('reports.income') }}">
            <i class="bi bi-graph-up-arrow"></i> Laba Rugi
        </a>

        {{-- Menu administrasi ditampilkan hanya untuk peran yang mengelola akses pengguna. --}}
        @if (in_array(auth()->user()->role, ['Developer', 'Pemilik'], true))
        <div class="nav-label">Pengaturan</div>
        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
            <i class="bi bi-people"></i> Manajemen Pengguna
        </a>
        @endif

        <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">
            <i class="bi bi-person-circle"></i> Profil Saya
        </a>

        <div class="sidebar-account">
            <div class="account-name">{{ auth()->user()->name }}</div>
            <div class="account-detail">{{ auth()->user()->role }} · {{ auth()->user()->business_name }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm w-100" type="submit">
                    <i class="bi bi-box-arrow-left me-2"></i>Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn mobile-toggle" type="button" aria-label="Buka navigasi"
                    aria-controls="sidebar" aria-expanded="false"
                    onclick="const sidebar = document.getElementById('sidebar'); const isOpen = sidebar.classList.toggle('open'); this.setAttribute('aria-expanded', isOpen);">
                    <i class="bi bi-list"></i>
                </button>
                <div class="topbar-context">Daydream <span class="mx-1">/</span> <strong>@yield('heading', 'Dashboard')</strong></div>
            </div>
            <div class="topbar-user">
                <div>
                    <div class="topbar-user-name">{{ auth()->user()->name }}</div>
                    <div class="topbar-date">{{ now()->translatedFormat('l, d F Y') }}</div>
                </div>
                <div class="avatar"><i class="bi bi-person-fill"></i></div>
            </div>
        </header>

        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
        @endif
        @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
        @endif
        @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Periksa kembali input:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>