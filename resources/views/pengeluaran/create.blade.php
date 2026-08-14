@extends('layouts.app')
@section('title', 'Tambah Pengeluaran — SI Keuangan BRM')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-header-title">Tambah Pengeluaran</h1>
        <p class="page-header-sub mb-0">Catat transaksi pengeluaran baru</p>
    </div>
    <a href="{{ route('pengeluaran.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-4">

    {{-- ── KOLOM KIRI: FORM ─────────────────────────────────── --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('pengeluaran.store') }}">
                    @csrf

                    {{-- Tanggal --}}
                    <div class="mb-4">
                        <label for="tanggal" class="form-label">Tanggal Transaksi</label>
                        <input type="date" id="tanggal" name="tanggal"
                               class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-4">
                        <label class="form-label">Kategori Pengeluaran</label>
                        <div class="btn-group-segmented w-100">
                            @foreach([
                                ['bahan_baku',       'bi-box-seam-fill',     'Bahan Baku'],
                                ['biaya_produksi',   'bi-gear-fill',         'Produksi'],
                                ['upah_sopir',       'bi-truck',             'Upah Sopir'],
                                ['operasional_lain', 'bi-three-dots-vertical','Lainnya'],
                                ['kasbon',           'bi-cash-stack',        'Kasbon'],
                            ] as [$val, $icon, $label])
                                <input type="radio" class="btn-check" name="kategori"
                                       id="kat-{{ $val }}" value="{{ $val }}"
                                       {{ old('kategori', request('kategori', 'bahan_baku')) === $val ? 'checked' : '' }}>
                                <label class="btn w-100" for="kat-{{ $val }}">
                                    <i class="bi {{ $icon }}"></i>
                                    <span class="d-none d-sm-inline ms-1">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- === BAHAN BAKU === --}}
                    <div id="sec-bahan_baku" class="form-section">
                        <div class="mb-3">
                            <label for="keterangan_bk" class="form-label">Keterangan Bahan Baku</label>
                            <input type="text" id="keterangan_bk" name="keterangan"
                                   class="form-control @error('keterangan') is-invalid @enderror"
                                   value="{{ old('keterangan') }}"
                                   placeholder="mis. Jagung giling, bungkil kedelai, dedak...">
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- === BIAYA PRODUKSI === --}}
                    <div id="sec-biaya_produksi" class="form-section hidden">
                        <div class="mb-3">
                            <label class="form-label">Jenis Produksi</label>
                            <div class="btn-group-segmented">
                                @foreach(['muat','bongkar','giling'] as $jp)
                                    <input type="radio" class="btn-check" name="jenis_produksi"
                                           id="jp-{{ $jp }}" value="{{ $jp }}"
                                           {{ old('jenis_produksi', 'muat') === $jp ? 'checked' : '' }}>
                                    <label class="btn" for="jp-{{ $jp }}">{{ ucfirst(str_replace('_',' ', $jp)) }}</label>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_kg" class="form-label">Jumlah (kg)</label>
                            <div class="input-group">
                                <input type="number" id="jumlah_kg" name="jumlah_kg"
                                       class="form-control @error('jumlah_kg') is-invalid @enderror"
                                       value="{{ old('jumlah_kg') }}" step="0.01" min="0" placeholder="0.00">
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                    </div>

                    {{-- === UPAH SOPIR === --}}
                    <div id="sec-upah_sopir" class="form-section hidden">
                        <div class="mb-3">
                            <label for="id_karyawan" class="form-label">Nama Sopir</label>
                            <select id="id_karyawan" name="id_karyawan"
                                    class="form-select @error('id_karyawan') is-invalid @enderror">
                                <option value="">-- Pilih Sopir --</option>
                                @foreach($sopirList as $s)
                                    <option value="{{ $s->id }}" {{ old('id_karyawan') == $s->id ? 'selected' : '' }}>
                                        {{ $s->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Perjalanan</label>
                            <select name="jenis_perjalanan"
                                    class="form-select @error('jenis_perjalanan') is-invalid @enderror">
                                <option value="">-- Pilih Rute --</option>
                                @foreach($tarifPerjalanan as $dt)
                                    <option value="{{ $dt->jenis }}"
                                            {{ old('jenis_perjalanan') === $dt->jenis ? 'selected' : '' }}>
                                        {{ ucfirst($dt->jenis) }}
                                        (Rp {{ number_format($dt->nominal_tarif, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- === OPERASIONAL LAIN === --}}
                    <div id="sec-operasional_lain" class="form-section hidden">
                        <div class="mb-3">
                            <label for="keterangan_ol" class="form-label">Keterangan</label>
                            <textarea id="keterangan_ol" name="keterangan" rows="3"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Jelaskan jenis pengeluaran...">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>

                    {{-- === KASBON === --}}
                    <div id="sec-kasbon" class="form-section hidden">
                        <div class="mb-3">
                            <label for="id_karyawan_kasbon" class="form-label">Pilih Karyawan</label>
                            <select id="id_karyawan_kasbon" name="id_karyawan"
                                    class="form-select @error('id_karyawan') is-invalid @enderror">
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($karyawanList as $k)
                                    <option value="{{ $k->id }}" {{ old('id_karyawan') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan_kasbon" class="form-label">Keterangan Kasbon</label>
                            <textarea id="keterangan_kasbon" name="keterangan" rows="2"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Keterangan (opsional)...">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>

                    {{-- Nominal --}}
                    <div id="sec-nominal" class="mb-4">
                        <label for="nominal" class="form-label">Nominal</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="nominal" name="nominal"
                                   class="form-control @error('nominal') is-invalid @enderror"
                                   value="{{ old('nominal') }}" step="1" min="0"
                                   placeholder="0">
                        </div>

                        @error('nominal')
                            <div class="text-brick mt-1" style="font-size:var(--text-xs);">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan Transaksi
                        </button>
                        <a href="{{ route('pengeluaran.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const katInputs = document.querySelectorAll('input[name="kategori"]');
    const sections  = ['bahan_baku','biaya_produksi','upah_sopir','operasional_lain', 'kasbon'];

    function updateLayout() {
        const kat = document.querySelector('input[name="kategori"]:checked')?.value || 'bahan_baku';
        sections.forEach(sec => {
            const el = document.getElementById('sec-' + sec);
            if (el) {
                const isHidden = (sec !== kat);
                el.classList.toggle('hidden', isHidden);
                
                // Disable input pada section yang tersembunyi agar value tidak terkirim (menghindari duplikasi name)
                const inputs = el.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    input.disabled = isHidden;
                });
            }
        });

        const nominalSec = document.getElementById('sec-nominal');
        const nominalInput = document.getElementById('nominal');
        if (kat === 'bahan_baku' || kat === 'operasional_lain' || kat === 'kasbon') {
            nominalSec.classList.remove('d-none');
            nominalInput.required = true;
        } else {
            nominalSec.classList.add('d-none');
            nominalInput.required = false;
        }
    }

    katInputs.forEach(inp => inp.addEventListener('change', updateLayout));
    updateLayout();
});
</script>

@endsection
