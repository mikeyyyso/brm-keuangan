@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Edit Data Karyawan</h4>
</div>

<div class="card border-0 shadow-sm col-md-8">
    <form method="POST" action="{{ route('karyawan.update', $karyawan) }}" class="card-body p-4">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Karyawan</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $karyawan->nama) }}" required placeholder="Masukkan nama lengkap karyawan">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Jenis Pekerjaan</label>
            <select name="jenis" id="jenis" class="form-select" required>
                <option value="produksi" {{ $karyawan->jenis === 'produksi' ? 'selected' : '' }}>Produksi (Giling / Muat / Bongkar)</option>
                <option value="sopir" {{ $karyawan->jenis === 'sopir' ? 'selected' : '' }}>Sopir</option>
                <option value="kepala_gudang" {{ $karyawan->jenis === 'kepala_gudang' ? 'selected' : '' }}>Kepala Gudang</option>
            </select>
        </div>

        <div id="field_gaji_tetap" class="mb-3 {{ $karyawan->jenis === 'kepala_gudang' ? '' : 'd-none' }}">
            <label class="form-label fw-semibold" id="label_gaji_tetap">Nominal Gaji Tetap (Rp / {{ $karyawan->jenis === 'kepala_gudang' ? 'Bulan' : 'Hari Kerja' }})</label>
            <input type="number" name="gaji_tetap" id="gaji_tetap" class="form-control" value="{{ old('gaji_tetap', $karyawan->gaji_tetap) }}" {{ $karyawan->jenis === 'kepala_gudang' ? 'required' : '' }} placeholder="mis. 150000">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold d-block">Status Karyawan</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status_aktif" id="status_aktif_1" value="1" {{ $karyawan->status_aktif ? 'checked' : '' }}>
                <label class="form-check-label" for="status_aktif_1">Aktif</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status_aktif" id="status_aktif_0" value="0" {{ !$karyawan->status_aktif ? 'checked' : '' }}>
                <label class="form-check-label" for="status_aktif_0">Tidak Aktif</label>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary shadow-sm px-4"><i class="bi bi-save me-1"></i> Perbarui Karyawan</button>
            <a href="{{ route('karyawan.index') }}" class="btn btn-light ms-2">Batal</a>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var jenisSelect = document.getElementById('jenis');
    var fieldGajiTetap = document.getElementById('field_gaji_tetap');
    var inputGajiTetap = document.getElementById('gaji_tetap');
    var labelGajiTetap = document.getElementById('label_gaji_tetap');

    jenisSelect.addEventListener('change', function () {
        if (this.value === 'kepala_gudang') {
            fieldGajiTetap.classList.remove('d-none');
            inputGajiTetap.setAttribute('required', 'required');
            labelGajiTetap.textContent = 'Nominal Gaji Tetap (Rp / Bulan)';
        } else if (this.value !== '') {
            fieldGajiTetap.classList.add('d-none');
            inputGajiTetap.removeAttribute('required');
            labelGajiTetap.textContent = 'Nominal Gaji Tetap (Rp / Hari Kerja)';
        }
    });
});
</script>
@endsection
