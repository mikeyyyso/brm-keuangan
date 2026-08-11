@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Tambah Transaksi Pengeluaran</h4>
</div>

<div class="card border-0 shadow-sm col-md-8">
    <form method="POST" action="{{ route('pengeluaran.store') }}" class="card-body p-4">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="kategori" id="kategori" class="form-select" required>
                <option value="">-- pilih kategori --</option>
                <option value="bahan_baku">Bahan Baku</option>
                <option value="biaya_produksi">Biaya Produksi (Giling/Muat/Bongkar)</option>
                <option value="upah_sopir">Upah Sopir</option>
                <option value="operasional_lain">Operasional Lain</option>
            </select>
        </div>

        <div id="field_manual" class="mb-3 d-none p-3 bg-light rounded-3 border">
            <label class="form-label fw-semibold">Nominal (Rp)</label>
            <input type="number" name="nominal" class="form-control mb-2">
            <label class="form-label fw-semibold mt-2">Keterangan</label>
            <input type="text" name="keterangan" class="form-control" placeholder="mis. beli jagung 500kg dari Supplier A">
        </div>

        <div id="field_produksi" class="mb-3 d-none p-3 bg-light rounded-3 border">
            <label class="form-label fw-semibold">Jenis Produksi</label>
            <select name="jenis_produksi" class="form-select mb-2">
                <option value="giling">Giling (Rp 75/kg)</option>
                <option value="muat">Muat (Rp 15/kg)</option>
                <option value="bongkar">Bongkar (Rp 15/kg)</option>
            </select>
            <label class="form-label fw-semibold mt-2">Jumlah (kg)</label>
            <input type="number" step="0.01" name="jumlah_kg" class="form-control">
            <div class="form-text text-primary mt-2"><i class="bi bi-info-circle me-1"></i>Nominal dihitung otomatis oleh sistem berdasarkan tarif yang berlaku.</div>
        </div>

        <div id="field_sopir" class="mb-3 d-none p-3 bg-light rounded-3 border">
            <label class="form-label fw-semibold">Jenis Perjalanan (Tujuan)</label>
            <select name="jenis_perjalanan" class="form-select">
                @foreach($tarifPerjalanan as $t)
                    <option value="{{ $t->jenis }}">{{ ucfirst($t->jenis) }} (Rp {{ number_format($t->nominal_tarif, 0, ',', '.') }})</option>
                @endforeach
            </select>
            <div class="form-text text-primary mt-2"><i class="bi bi-info-circle me-1"></i>Nominal dihitung otomatis oleh sistem berdasarkan tarif yang berlaku.</div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary shadow-sm px-4"><i class="bi bi-save me-1"></i> Simpan Transaksi</button>
            <a href="{{ route('pengeluaran.index') }}" class="btn btn-light ms-2">Batal</a>
        </div>
    </form>
</div>

<script>
const kategoriEl = document.getElementById('kategori');
const fields = {
    bahan_baku: document.getElementById('field_manual'),
    operasional_lain: document.getElementById('field_manual'),
    biaya_produksi: document.getElementById('field_produksi'),
    upah_sopir: document.getElementById('field_sopir'),
};
kategoriEl.addEventListener('change', function () {
    Object.values(fields).forEach(f => f.classList.add('d-none'));
    if (fields[this.value]) fields[this.value].classList.remove('d-none');
});
</script>
@endsection
