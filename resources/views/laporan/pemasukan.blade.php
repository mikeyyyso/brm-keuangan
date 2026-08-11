@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Laporan Pemasukan</h4>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <i class="bi bi-calendar3 text-muted ms-2 me-2"></i>
            </div>
            <div class="col-auto">
                <input type="date" name="start" value="{{ $start }}" class="form-control border-0 bg-light">
            </div>
            <div class="col-auto text-muted">s/d</div>
            <div class="col-auto">
                <input type="date" name="end" value="{{ $end }}" class="form-control border-0 bg-light">
            </div>
            <div class="col-auto">
                <button class="btn btn-secondary shadow-sm"><i class="bi bi-funnel-fill me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-inline-block px-4 py-3">
    <div class="text-uppercase small fw-bold text-success mb-1">Total Terverifikasi</div>
    <div class="fs-4 fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</div>
</div>

<div class="card border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-transparent mobile-cards mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Pelanggan</th>
                        <th>Kuantitas (Kg)</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($data as $d)
                    <tr>
                        <td data-label="Tanggal">{{ $d->tanggal }}</td>
                        <td data-label="Jenis"><span class="badge bg-info text-dark">{{ ucfirst($d->jenis_penjualan) }}</span></td>
                        <td data-label="Pelanggan">{{ $d->nama_pelanggan }}</td>
                        <td data-label="Kuantitas (Kg)">{{ number_format($d->kuantitas_kg, 2, ',', '.') }}</td>
                        <td data-label="Nominal" class="fw-semibold text-success">Rp {{ number_format($d->nominal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data pada rentang ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
