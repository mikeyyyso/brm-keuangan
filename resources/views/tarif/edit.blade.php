@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Ubah Tarif: {{ ucfirst($tarif->jenis) }}</h4>
</div>

<div class="card border-0 shadow-sm col-md-6">
    <form method="POST" action="{{ route('tarif.update', $tarif) }}" class="card-body p-4">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="form-label fw-semibold">Nominal Tarif <span class="text-muted small fw-normal">{{ $tarif->kategori == 'produksi' ? '(per kg)' : '(flat per perjalanan)' }}</span></label>
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-light border-end-0">Rp</span>
                <input type="number" name="nominal_tarif" class="form-control border-start-0 ps-0" value="{{ $tarif->nominal_tarif }}" required>
            </div>
        </div>

        <div>
            <button class="btn btn-primary shadow-sm px-4"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
            <a href="{{ route('tarif.index') }}" class="btn btn-light ms-2">Batal</a>
        </div>
    </form>
</div>
@endsection
