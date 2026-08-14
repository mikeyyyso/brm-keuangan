@extends('layouts.app')
@section('title', 'Dashboard — SI Keuangan BRM')
@section('content')

@php
    $bulanIni   = \Carbon\Carbon::now()->month;
    $tahunIni   = \Carbon\Carbon::now()->year;
    $namaBulan  = \Carbon\Carbon::now()->translatedFormat('F Y');

    $totalPemasukan   = \App\Models\Pemasukan::whereMonth('tanggal', $bulanIni)->whereYear('tanggal', $tahunIni)->where('status', 'terverifikasi')->sum('nominal');
    $totalPengeluaran = \App\Models\Pengeluaran::whereMonth('tanggal', $bulanIni)->whereYear('tanggal', $tahunIni)->sum('nominal');
    $kasbonOutstanding= \App\Models\Kasbon::sum('sisa');

    $pendingPemasukan  = \App\Models\Pemasukan::where('status', 'belum_diverifikasi')->count();
    $pendingPenggajian = \App\Models\Penggajian::where('status', 'diproses')->count();
@endphp

{{-- Page header --}}
<div class="page-header d-print-none">
    <div>
        <h1 class="page-header-title">Dashboard</h1>
        <p class="page-header-sub mb-0">Ringkasan keuangan {{ $namaBulan }}</p>
    </div>
    <span style="font-size:var(--text-xs);color:var(--ink-muted);">
        <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
    </span>
</div>

{{-- ── ACTION PANEL ─────────────────────────────────────────── --}}
@php
    $hasAlertPemilik = auth()->user()->isPemilik() && ($pendingPemasukan > 0 || $needsFixIncomeCount > 0);
    $hasAlertKeuangan = auth()->user()->isBagianKeuangan() && ($unverifiedIncomeCount > 0 || $unconfirmedPayrollCount > 0);
@endphp

@if($hasAlertPemilik || $hasAlertKeuangan)
<div class="action-panel d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4 d-print-none">
    <div>
        <div class="fw-bold text-ochre mb-1" style="font-size:var(--text-sm);">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>Perlu Tindakan
        </div>
        <p class="mb-0" style="font-size:var(--text-sm);color:var(--ink);">
            @if(auth()->user()->isPemilik())
                @if($pendingPemasukan > 0)
                    <strong>{{ $pendingPemasukan }}</strong> pemasukan menunggu verifikasi.
                @endif
                @if($needsFixIncomeCount > 0)
                    <strong>{{ $needsFixIncomeCount }}</strong> pemasukan ditolak (perlu diperbaiki).
                @endif
            @elseif(auth()->user()->isBagianKeuangan())
                @if($unverifiedIncomeCount > 0)
                    <strong>{{ $unverifiedIncomeCount }}</strong> pemasukan butuh verifikasi.
                @endif
                @if($unconfirmedPayrollCount > 0)
                    <strong>{{ $unconfirmedPayrollCount }}</strong> penggajian belum dikonfirmasi.
                @endif
            @endif
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if(auth()->user()->isPemilik() && $needsFixIncomeCount > 0)
        <a href="{{ route('pemasukan.index', ['status' => 'perlu_diperbaiki']) }}"
           class="btn btn-sm btn-danger text-white">
            <i class="bi bi-pencil-square"></i> Perbaiki Pemasukan
        </a>
        @endif

        @if(auth()->user()->isBagianKeuangan() && $unverifiedIncomeCount > 0)
        <a href="{{ route('pemasukan.index', ['status' => 'belum_diverifikasi']) }}"
           class="btn btn-sm btn-primary">
            <i class="bi bi-check2-circle"></i> Verifikasi Pemasukan
        </a>
        @endif
        @if(auth()->user()->isBagianKeuangan() && $unconfirmedPayrollCount > 0)
        <a href="{{ route('penggajian.index', ['status' => 'diproses']) }}" class="btn btn-sm btn-light">
            <i class="bi bi-people"></i> Lihat Penggajian
        </a>
        @endif
    </div>
</div>
@endif

{{-- ── STAT CARDS ────────────────────────────────────────────── --}}
<div class="row g-3 mb-4 d-print-none">
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card">
            <div class="stat-icon bg-moss-soft" style="color:var(--moss);">
                <i class="bi bi-arrow-down-circle-fill"></i>
            </div>
            <div class="stat-label">Pemasukan Bulan Ini</div>
            <div class="stat-value text-moss">
                <span class="nominal-prefix">Rp</span>{{ number_format($totalPemasukan, 0, ',', '.') }}
            </div>
            <div style="font-size:var(--text-2xs);color:var(--ink-muted);margin-top:0.4rem;">
                Hanya transaksi terverifikasi
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card">
            <div class="stat-icon bg-brick-soft" style="color:var(--brick);">
                <i class="bi bi-arrow-up-circle-fill"></i>
            </div>
            <div class="stat-label">Pengeluaran Bulan Ini</div>
            <div class="stat-value text-brick">
                <span class="nominal-prefix">Rp</span>{{ number_format($totalPengeluaran, 0, ',', '.') }}
            </div>
            <div style="font-size:var(--text-2xs);color:var(--ink-muted);margin-top:0.4rem;">
                Semua kategori pengeluaran
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card">
            <div class="stat-icon bg-ochre-soft" style="color:var(--ochre);">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div class="stat-label">Kasbon Outstanding</div>
            <div class="stat-value text-ochre">
                <span class="nominal-prefix">Rp</span>{{ number_format($kasbonOutstanding, 0, ',', '.') }}
            </div>
            <div style="font-size:var(--text-2xs);color:var(--ink-muted);margin-top:0.4rem;">
                Total sisa pinjaman karyawan
            </div>
        </div>
    </div>
</div>

{{-- ── CHART ─────────────────────────────────────────────────── --}}
<div class="card d-print-none">
    <div class="card-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0" style="font-family:var(--font-display);font-size:var(--text-base);">Grafik Keuangan 6 Bulan</h5>
                <p class="mb-0 mt-1" style="font-size:var(--text-xs);color:var(--ink-muted);">
                    Pemasukan terverifikasi vs total pengeluaran
                </p>
            </div>
        </div>
    </div>
    <div class="card-body" style="padding-top:0.75rem !important;">
        <div style="position:relative;height:300px;width:100%;">
            <canvas id="financialChart"></canvas>
        </div>
    </div>
</div>

<script src="{{ asset('js/chart.umd.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var ctx = document.getElementById('financialChart');
    if (!ctx) return;

    var labels      = {!! json_encode($labels) !!};
    var incomeData  = {!! json_encode($incomeData) !!};
    var expenseData = {!! json_encode($expenseData) !!};

    new Chart(ctx.getContext('2d'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: incomeData,
                    backgroundColor: 'rgba(74,107,62,0.75)',
                    borderColor: 'rgba(74,107,62,1)',
                    borderWidth: 1,
                    borderRadius: 4,
                    maxBarThickness: 32
                },
                {
                    label: 'Pengeluaran',
                    data: expenseData,
                    backgroundColor: 'rgba(154,59,43,0.65)',
                    borderColor: 'rgba(154,59,43,1)',
                    borderWidth: 1,
                    borderRadius: 4,
                    maxBarThickness: 32
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        boxWidth: 10,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { family: "'IBM Plex Sans', sans-serif", size: 12 }
                    }
                },
                tooltip: {
                    backgroundColor: '#1C1C18',
                    titleFont: { family: "'IBM Plex Sans', sans-serif", size: 12, weight: '600' },
                    bodyFont:  { family: "'IBM Plex Mono', monospace", size: 12 },
                    padding: 12,
                    callbacks: {
                        label: function(ctx) {
                            return ' ' + ctx.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: "'IBM Plex Sans', sans-serif", size: 11 } },
                    border: { color: '#E2E0D8' }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#E2E0D8', lineWidth: 1 },
                    border: { display: false },
                    ticks: {
                        font: { family: "'IBM Plex Mono', monospace", size: 11 },
                        callback: function(v) {
                            if (v >= 1000000) return 'Rp ' + (v/1000000).toFixed(0) + 'Jt';
                            if (v >= 1000)    return 'Rp ' + (v/1000).toFixed(0) + 'Rb';
                            return 'Rp ' + v;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection
