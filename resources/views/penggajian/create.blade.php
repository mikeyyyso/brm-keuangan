@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Proses Penggajian Harian</h4>
</div>

<div class="card border-0 shadow-sm col-md-8 mb-4">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('penggajian.create') }}" class="row g-2 align-items-center mb-4">
            <div class="col-auto">
                <input type="date" name="periode" value="{{ $periode }}" class="form-control border-0 bg-light">
            </div>
            <div class="col-auto">
                <button class="btn btn-secondary shadow-sm"><i class="bi bi-search me-1"></i> Cek Periode</button>
            </div>
        </form>

        <div class="p-3 bg-light rounded-3 border mb-4">
            <p class="mb-1 text-muted small text-uppercase fw-semibold">Ringkasan Biaya</p>
            <p class="mb-1">Total Biaya Produksi (giling+muat+bongkar) tanggal <strong>{{ $periode }}</strong>:
                <span class="fw-semibold text-dark">Rp {{ number_format($totalProduksi, 0, ',', '.') }}</span></p>
            <p class="mb-0">Total Upah Sopir tanggal <strong>{{ $periode }}</strong>:
                <span class="fw-semibold text-dark">Rp {{ number_format($totalSopir, 0, ',', '.') }}</span></p>
        </div>

        @if($sudahDiproses)
            <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-0">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> Penggajian untuk tanggal <strong>{{ $periode }}</strong> sudah diproses sebelumnya.
            </div>
        @else
            <form method="POST" action="{{ route('penggajian.store') }}">
                @csrf
                <input type="hidden" name="periode" value="{{ $periode }}">
                
                <div class="mb-4">
                    <label class="form-label fw-semibold">Jumlah Karyawan Produksi yang Bekerja Hari Ini</label>
                    <input type="number" name="jumlah_karyawan_bekerja" class="form-control" min="1" required>
                    <div class="form-text text-primary mt-2"><i class="bi bi-info-circle me-1"></i>Total biaya produksi di atas akan dibagi rata ke jumlah ini. Upah sopir dihitung terpisah (tidak dibagi).</div>
                </div>
                
                <button class="btn btn-primary shadow-sm px-4"><i class="bi bi-gear-fill me-1"></i> Proses & Simpan Penggajian</button>
                <a href="{{ route('penggajian.index') }}" class="btn btn-light ms-2">Batal</a>
            </form>
        @endif
    </div>
</div>
@endsection
