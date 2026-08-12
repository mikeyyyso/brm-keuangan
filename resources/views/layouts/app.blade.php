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
    <!-- ===================== SIDEBAR ===================== -->
    <nav id="sidebar" class="d-print-none">
        <!-- Brand -->
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <div>
                <div class="sidebar-brand-text">SI Keuangan</div>
                <div class="sidebar-brand-sub">Berkah Rahayu Mandiri</div>
            </div>
        </div>

        <!-- Nav -->
        <div class="sidebar-nav">

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>

            @if(auth()->user()->isBagianKeuangan() || auth()->user()->isPemilik())
            <!-- TRANSAKSI group -->
            <div class="sidebar-group-label">Transaksi</div>
            <a href="{{ route('pemasukan.index') }}"
               class="sidebar-link {{ request()->routeIs('pemasukan.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-down-circle"></i> Pemasukan
            </a>
            @if(auth()->user()->isBagianKeuangan())
            <a href="{{ route('pengeluaran.index') }}"
               class="sidebar-link {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-up-circle"></i> Pengeluaran
            </a>
            @endif
            @endif

            @if(auth()->user()->isBagianKeuangan())
            <!-- PENGGAJIAN group -->
            <div class="sidebar-group-label">Penggajian</div>
            <a href="{{ route('penggajian.index') }}"
               class="sidebar-link {{ request()->routeIs('penggajian.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Data Gaji
            </a>
            <a href="{{ route('kasbon.index') }}"
               class="sidebar-link {{ request()->routeIs('kasbon.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i> Kasbon
            </a>

            <!-- MASTER DATA group -->
            <div class="sidebar-group-label">Master Data</div>
            <a href="{{ route('karyawan.index') }}"
               class="sidebar-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
                <i class="bi bi-person-lines-fill"></i> Karyawan
            </a>
            <a href="{{ route('tarif.index') }}"
               class="sidebar-link {{ request()->routeIs('tarif.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Tarif & Upah
            </a>
            @endif

            <!-- LAPORAN group -->
            <div class="sidebar-group-label">Laporan</div>
            <a href="#collapseLaporan" data-bs-toggle="collapse" role="button"
                class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active expanded' : '' }}"
                aria-expanded="{{ request()->routeIs('laporan.*') ? 'true' : 'false' }}"
                aria-controls="collapseLaporan">
                <i class="bi bi-file-earmark-bar-graph"></i>
                Laporan
                <i class="bi bi-chevron-down sidebar-chevron"></i>
            </a>
            <div id="collapseLaporan" class="collapse {{ request()->routeIs('laporan.*') ? 'show' : '' }}">
                <div class="sidebar-sub show pt-1 pb-2">
                    <a href="{{ route('laporan.pemasukan') }}"
                       class="sidebar-sub-link {{ request()->routeIs('laporan.pemasukan') ? 'active' : '' }}">
                        <i class="bi bi-circle-fill" style="font-size:0.4rem;"></i> Lap. Pemasukan
                    </a>
                    <a href="{{ route('laporan.pengeluaran') }}"
                       class="sidebar-sub-link {{ request()->routeIs('laporan.pengeluaran') ? 'active' : '' }}">
                        <i class="bi bi-circle-fill" style="font-size:0.4rem;"></i> Lap. Pengeluaran
                    </a>
                    <a href="{{ route('laporan.penggajian') }}"
                       class="sidebar-sub-link {{ request()->routeIs('laporan.penggajian') ? 'active' : '' }}">
                        <i class="bi bi-circle-fill" style="font-size:0.4rem;"></i> Lap. Penggajian
                    </a>
                </div>
            </div>

        </div><!-- /sidebar-nav -->
    </nav><!-- /#sidebar -->

    <!-- ===================== PAGE CONTENT ===================== -->
    <div id="page-content-wrapper">
        <!-- Topbar -->
        <div class="topbar d-print-none">
            <button class="btn btn-light btn-sm d-md-none" id="menu-toggle" title="Menu">
                <i class="bi bi-list fs-5"></i>
            </button>

            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- User info -->
                <div class="text-end d-none d-sm-block me-1">
                    <div class="topbar-user-name">{{ auth()->user()->nama }}</div>
                    <div class="topbar-user-role">{{ auth()->user()->role === 'pemilik' ? 'Pemilik' : 'Bagian Keuangan' }}</div>
                </div>

                <!-- Notification bell -->
                @php
                    $unreadNotifications = auth()->user()->notifikasis()->where('is_read', false)->latest()->take(5)->get();
                    $unreadCount = auth()->user()->notifikasis()->where('is_read', false)->count();
                @endphp
                <div class="dropdown">
                    <button class="notif-bell-btn" type="button"
                            id="bellDropdown" data-bs-toggle="dropdown"
                            aria-expanded="false" title="Notifikasi">
                        <i class="bi bi-bell fs-6"></i>
                        @if($unreadCount > 0)
                            <span class="notif-count-badge {{ $unreadCount > 0 ? 'pulse-once' : '' }}">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bellDropdown"
                        style="width:300px; max-height:360px; overflow-y:auto; padding:0.5rem;">
                        <li class="d-flex justify-content-between align-items-center px-2 py-1 mb-1">
                            <span class="fw-bold text-ink" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.08em;">Notifikasi</span>
                            @if($unreadCount > 0)
                            <form action="{{ route('notifikasi.bacaSemua') }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-link p-0 text-decoration-none" style="font-size:0.75rem;color:var(--ochre);">Baca Semua</button>
                            </form>
                            @endif
                        </li>
                        <li><hr class="dropdown-divider mt-0 mb-1"></li>
                        @forelse($unreadNotifications as $notif)
                            <li>
                                <form action="{{ route('notifikasi.baca', $notif) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 border-0 bg-transparent text-start w-100" style="white-space:normal;">
                                        <div class="fw-semibold text-ink" style="font-size:0.82rem;line-height:1.3;">{{ $notif->judul }}</div>
                                        <div class="text-muted mt-1" style="font-size:0.75rem;line-height:1.3;">{{ $notif->pesan }}</div>
                                        <div style="font-size:0.7rem;color:var(--ink-muted);margin-top:3px;">{{ $notif->created_at->diffForHumans() }}</div>
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li class="text-center py-3" style="font-size:0.8rem;color:var(--ink-muted);">Tidak ada notifikasi baru.</li>
                        @endforelse
                        <li><hr class="dropdown-divider mb-0 mt-1"></li>
                        <li class="text-center py-2">
                            <a href="{{ route('notifikasi.index') }}" style="font-size:0.78rem;color:var(--ochre);font-weight:600;">
                                Lihat Semua Notifikasi
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-light btn-sm" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-md-inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div><!-- /topbar -->

        <!-- Main content area -->
        <div class="container-fluid p-4 pb-5">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-print-none mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-print-none mb-4" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show d-print-none mb-4" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Terdapat kesalahan input:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div><!-- /#page-content-wrapper -->
</div><!-- /#wrapper -->

@else
    <div class="container mb-5">
        @yield('content')
    </div>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Mobile sidebar toggle
    var sidebar = document.getElementById("sidebar");
    var toggle  = document.getElementById("menu-toggle");
    if (toggle && sidebar) {
        toggle.addEventListener("click", function (e) {
            e.preventDefault();
            sidebar.classList.toggle("show");
        });
        // Close sidebar when clicking outside on mobile
        document.addEventListener("click", function(e) {
            if (window.innerWidth < 768 && sidebar.classList.contains("show")) {
                if (!sidebar.contains(e.target) && e.target !== toggle && !toggle.contains(e.target)) {
                    sidebar.classList.remove("show");
                }
            }
        });
    }



    // Auto-dismiss flash messages after 5 seconds
    setTimeout(function () {
        document.querySelectorAll(".alert.fade.show").forEach(function(el) {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            if (bsAlert) bsAlert.close();
        });
    }, 5000);
});
</script>
</body>
</html>
