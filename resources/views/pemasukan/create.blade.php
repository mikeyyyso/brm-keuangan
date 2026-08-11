@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Tambah Transaksi Pemasukan</h4>
</div>

<div class="card border-0 shadow-sm col-md-8">
    <form method="POST" action="{{ route('pemasukan.store') }}" class="card-body p-4">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Jenis Penjualan</label>
            <select name="jenis_penjualan" class="form-select" required>
                <option value="lokal" {{ old('jenis_penjualan') == 'lokal' ? 'selected' : '' }}>Lokal</option>
                <option value="daerah" {{ old('jenis_penjualan') == 'daerah' ? 'selected' : '' }}>Daerah</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Daerah Tujuan <span class="text-muted small fw-normal">(isi jika penjualan daerah)</span></label>
            <input type="text" name="daerah_tujuan" class="form-control" value="{{ old('daerah_tujuan') }}">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan') }}" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Kuantitas (kg)</label>
                <input type="number" step="0.01" name="kuantitas_kg" class="form-control" value="{{ old('kuantitas_kg') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nominal (Rp)</label>
                <input type="number" step="1" name="nominal" class="form-control" value="{{ old('nominal') }}" required>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-primary shadow-sm px-4"><i class="bi bi-save me-1"></i> Simpan Transaksi</button>
            <a href="{{ route('pemasukan.index') }}" class="btn btn-light ms-2">Batal</a>
        </div>
    </form>
</div>
@endsection
