@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Selamat datang, {{ auth()->user()->nama }}</h3>
    <p class="text-muted">Ringkasan tugas keuangan Anda hari ini.</p>
</div>

<div class="row row-cols-1 row-cols-md-3 g-4">
    <div class="col">
        <div class="card h-100 hover-lift border-0">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-graph-up-arrow fs-4"></i>
                    </div>
                    <h5 class="card-title fw-semibold mb-0">Pemasukan</h5>
                </div>
                <p class="text-muted small flex-grow-1">Input & pantau transaksi penjualan lokal maupun daerah.</p>
                <a href="{{ route('pemasukan.index') }}" class="btn btn-light w-100 mt-2 text-primary fw-semibold text-nowrap d-flex justify-content-center align-items-center gap-1">Buka Pemasukan <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    @if(auth()->user()->isBagianKeuangan())
    <div class="col">
        <div class="card h-100 hover-lift border-0">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-graph-down-arrow fs-4"></i>
                    </div>
                    <h5 class="card-title fw-semibold mb-0">Pengeluaran</h5>
                </div>
                <p class="text-muted small flex-grow-1">Catat bahan baku, produksi, sopir, dan biaya operasional lain.</p>
                <a href="{{ route('pengeluaran.index') }}" class="btn btn-light w-100 mt-2 text-danger fw-semibold text-nowrap d-flex justify-content-center align-items-center gap-1">Buka Pengeluaran <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 hover-lift border-0">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <h5 class="card-title fw-semibold mb-0">Penggajian</h5>
                </div>
                <p class="text-muted small flex-grow-1">Proses penggajian harian karyawan produksi dan sopir.</p>
                <a href="{{ route('penggajian.index') }}" class="btn btn-light w-100 mt-2 text-success fw-semibold text-nowrap d-flex justify-content-center align-items-center gap-1">Buka Penggajian <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
