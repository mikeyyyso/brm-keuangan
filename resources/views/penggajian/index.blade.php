@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Data Penggajian</h4>
    <a href="{{ route('penggajian.create') }}" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-1"></i> Input Gaji Baru</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <i class="bi bi-funnel text-muted ms-2"></i>
            </div>
            <div class="col-auto flex-grow-1 flex-md-grow-0">
                <input type="month" name="bulan" class="form-control border-0 bg-light" value="{{ request('bulan', date('Y-m')) }}" onchange="this.form.submit()">
            </div>
        </form>
    </div>
</div>

<div class="card border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-transparent mobile-cards mb-0">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Kategori</th>
                        <th>Jml Karyawan</th>
                        <th>Nominal/Orang</th>
                        <th>Total Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($penggajians as $p)
                    <tr>
                        <td data-label="Periode">{{ $p->periode }}</td>
                        <td data-label="Kategori">{{ ucfirst($p->kategori) }}</td>
                        <td data-label="Jml Karyawan">{{ $p->jumlah_karyawan_bekerja ?? '-' }}</td>
                        <td data-label="Nominal/Orang">{{ $p->nominal_per_orang ? 'Rp '.number_format($p->nominal_per_orang, 0, ',', '.') : '-' }}</td>
                        <td data-label="Total Nominal" class="fw-semibold">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                        <td data-label="Status">
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>{{ str_replace('_', ' ', $p->status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data gaji bulan ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($penggajians->hasPages())
    <div class="card-footer bg-white border-top-0 pt-3 pb-3">
        {{ $penggajians->links() }}
    </div>
    @endif
</div>
@endsection
