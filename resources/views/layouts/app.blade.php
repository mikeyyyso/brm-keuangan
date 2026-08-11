<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SI Keuangan BRM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

@auth
<div id="wrapper">
    <!-- Sidebar -->
    <div id="sidebar">
        <div class="sidebar-heading">
            <i class="bi bi-wallet2 text-primary"></i> SI Keuangan BRM
        </div>
        <div class="list-group list-group-flush mt-3">
            <a href="{{ route('dashboard') }}" class="list-group-item-action {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>
            <a href="{{ route('pemasukan.index') }}" class="list-group-item-action {{ request()->routeIs('pemasukan.*') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i> Pemasukan
            </a>
            @if(auth()->user()->isBagianKeuangan())
                <a href="{{ route('pengeluaran.index') }}" class="list-group-item-action {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}">
                    <i class="bi bi-graph-down-arrow"></i> Pengeluaran
                </a>
                <a href="{{ route('penggajian.index') }}" class="list-group-item-action {{ request()->routeIs('penggajian.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Penggajian
                </a>
                <a href="{{ route('tarif.index') }}" class="list-group-item-action {{ request()->routeIs('tarif.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Tarif
                </a>
            @endif
            
            <button type="button" id="laporan-toggle" class="list-group-item-action laporan-toggle border-0 bg-transparent w-100 text-start d-flex align-items-center"
                role="button" aria-expanded="{{ request()->routeIs('laporan.*') ? 'true' : 'false' }}" aria-controls="collapseLaporan" data-expanded="{{ request()->routeIs('laporan.*') ? 'true' : 'false' }}">
                <i class="bi bi-file-earmark-text"></i> Laporan <i class="bi bi-chevron-down ms-auto" style="font-size:0.8rem"></i>
            </button>
            <div id="collapseLaporan" class="laporan-collapse {{ request()->routeIs('laporan.*') ? 'show' : '' }}">
                <div class="ps-4">
                    <a href="{{ route('laporan.pemasukan') }}" class="list-group-item-action {{ request()->routeIs('laporan.pemasukan') ? 'active' : '' }}">Pemasukan</a>
                    <a href="{{ route('laporan.pengeluaran') }}" class="list-group-item-action {{ request()->routeIs('laporan.pengeluaran') ? 'active' : '' }}">Pengeluaran</a>
                    <a href="{{ route('laporan.penggajian') }}" class="list-group-item-action {{ request()->routeIs('laporan.penggajian') ? 'active' : '' }}">Penggajian</a>
                </div>
            </div>
        </div>
    </div>
    <!-- /#sidebar -->

    <!-- Page Content -->
    <div id="page-content-wrapper">
        <div class="topbar">
            <button class="btn btn-light d-md-none" id="menu-toggle">
                <i class="bi bi-list"></i>
            </button>
            <div class="ms-auto d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold text-dark">{{ auth()->user()->nama }}</div>
                    <div class="text-muted small" style="line-height: 1;">{{ auth()->user()->role === 'pemilik' ? 'Pemilik' : 'Bagian Keuangan' }}</div>
                </div>
                <div class="d-sm-none fw-semibold text-dark">{{ auth()->user()->nama }}</div>
                <button type="button" id="theme-toggle" class="btn btn-outline-secondary btn-sm rounded-pill">Dark</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm rounded-circle" style="width: 35px; height: 35px; padding: 0;" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="container-fluid p-4 mb-5">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
    <!-- /#page-content-wrapper -->
</div>
@else
    <div class="container mb-5">
        @yield('content')
    </div>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
