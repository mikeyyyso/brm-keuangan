@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Laporan Pengeluaran</h4>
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

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-danger text-white rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div class="text-uppercase small fw-bold mb-1 opacity-75">Total Pengeluaran</div>
                <div class="fs-4 fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="row g-2">
            @foreach($totalPerKategori as $kategori => $jumlah)
                <div class="col-md-6">
                    <div class="card border-0 bg-white shadow-sm h-100 rounded-3">
                        <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                            <span class="text-muted small fw-semibold">{{ ucfirst(str_replace('_', ' ', $kategori)) }}</span>
                            <strong class="text-danger">Rp {{ number_format($jumlah, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="card border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-transparent mobile-cards mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($data as $d)
                    <tr>
                        <td data-label="Tanggal">{{ $d->tanggal }}</td>
                        <td data-label="Kategori"><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $d->kategori)) }}</span></td>
                        <td data-label="Nominal" class="fw-semibold text-danger">Rp {{ number_format($d->nominal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
