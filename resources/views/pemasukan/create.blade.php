@extends('layouts.app')
@section('title', 'Tambah Pemasukan — SI Keuangan BRM')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-header-title">Tambah Pemasukan</h1>
        <p class="page-header-sub mb-0">Catat transaksi pemasukan baru</p>
    </div>
    <a href="{{ route('pemasukan.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('pemasukan.store') }}" id="formPemasukan">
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

                    {{-- Kategori Toggle --}}
                    <div class="mb-4">
                        <label class="form-label">Kategori Pemasukan</label>
                        <div class="btn-group-segmented w-100">
                            <input type="radio" class="btn-check" name="kategori" id="kat-penjualan"
                                   value="penjualan" {{ old('kategori', 'penjualan') === 'penjualan' ? 'checked' : '' }}>
                            <label class="btn w-100" for="kat-penjualan">
                                <i class="bi bi-bag-fill"></i> Penjualan
                            </label>
                            <input type="radio" class="btn-check" name="kategori" id="kat-hibah"
                                   value="hibah" {{ old('kategori') === 'hibah' ? 'checked' : '' }}>
                            <label class="btn w-100" for="kat-hibah">
                                <i class="bi bi-gift-fill"></i> Hibah
                            </label>
                            <input type="radio" class="btn-check" name="kategori" id="kat-modal"
                                   value="tambah_modal" {{ old('kategori') === 'tambah_modal' ? 'checked' : '' }}>
                            <label class="btn w-100" for="kat-modal">
                                <i class="bi bi-bank2"></i> Tambah Modal
                            </label>
                            <input type="radio" class="btn-check" name="kategori" id="kat-kasbon"
                                   value="pelunasan_kasbon" {{ old('kategori') === 'pelunasan_kasbon' ? 'checked' : '' }}>
                            <label class="btn w-100" for="kat-kasbon">
                                <i class="bi bi-cash-stack"></i> Kasbon Tunai
                            </label>
                        </div>
                        @error('kategori')
                            <div class="d-block text-brick mt-1" style="font-size:var(--text-xs);">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- === SECTION: PENJUALAN === --}}
                    <div id="section-penjualan" class="form-section">
                        <div class="mb-3">
                            <label class="form-label">Jenis Penjualan</label>
                            <div class="btn-group-segmented" style="width:fit-content;">
                                <input type="radio" class="btn-check" name="jenis_penjualan" id="jp-lokal"
                                       value="lokal" {{ old('jenis_penjualan', 'lokal') === 'lokal' ? 'checked' : '' }}>
                                <label class="btn" for="jp-lokal">Lokal</label>
                                <input type="radio" class="btn-check" name="jenis_penjualan" id="jp-daerah"
                                       value="daerah" {{ old('jenis_penjualan') === 'daerah' ? 'checked' : '' }}>
                                <label class="btn" for="jp-daerah">Daerah</label>
                            </div>
                        </div>
                        <div id="section-daerah" class="form-section mb-3">
                            <label for="daerah_tujuan" class="form-label">Daerah Tujuan</label>
                            <select id="daerah_tujuan" name="daerah_tujuan"
                                    class="form-select @error('daerah_tujuan') is-invalid @enderror">
                                <option value="">-- Pilih Daerah --</option>
                                @foreach($daerahList as $d)
                                    <option value="{{ $d }}" {{ old('daerah_tujuan') === $d ? 'selected' : '' }}>{{ $d }}</option>
                                @endforeach
                            </select>
                            @error('daerah_tujuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                            <input type="text" id="nama_pelanggan" name="nama_pelanggan"
                                   class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                   value="{{ old('nama_pelanggan') }}" placeholder="Nama pembeli / toko">
                            @error('nama_pelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="kuantitas_kg" class="form-label">Kuantitas (kg)</label>
                                <div class="input-group">
                                    <input type="number" id="kuantitas_kg" name="kuantitas_kg"
                                           class="form-control @error('kuantitas_kg') is-invalid @enderror"
                                           value="{{ old('kuantitas_kg') }}"
                                           step="0.01" min="0" placeholder="0.00">
                                    <span class="input-group-text">kg</span>
                                </div>
                                @error('kuantitas_kg')
                                    <div class="text-brick mt-1" style="font-size:var(--text-xs);">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col">
                                <label for="harga_per_kg" class="form-label">Harga per kg</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" id="harga_per_kg" name="harga_per_kg"
                                           class="form-control @error('harga_per_kg') is-invalid @enderror"
                                           value="{{ old('harga_per_kg') }}"
                                           step="1" min="0" placeholder="0">
                                </div>
                                @error('harga_per_kg')
                                    <div class="text-brick mt-1" style="font-size:var(--text-xs);">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        {{-- Auto-calc preview --}}
                        <div class="mb-4" id="calc-preview" style="display:none;">
                            <div style="background:var(--ochre-light);border:1px solid var(--ochre-mid);border-radius:var(--radius-sm);padding:0.6rem 1rem;font-size:var(--text-sm);">
                                <span class="text-muted">Total Nominal: </span>
                                <strong class="nominal-display" id="calc-result" style="font-size:var(--text-base);color:var(--ink);">Rp 0</strong>
                            </div>
                        </div>
                    </div>

                    {{-- === SECTION: HIBAH / TAMBAH MODAL / PELUNASAN KASBON === --}}
                    <div id="section-lainnya" class="form-section hidden">
                        <div class="mb-3" id="section-karyawan" style="display:none;">
                            <label for="id_karyawan" class="form-label">Karyawan</label>
                            <select id="id_karyawan" name="id_karyawan"
                                    class="form-select @error('id_karyawan') is-invalid @enderror">
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($karyawans as $k)
                                    <option value="{{ $k->id }}" {{ old('id_karyawan') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                                @endforeach
                            </select>
                            @error('id_karyawan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3" id="section-sumber-dana">
                            <label for="sumber_dana" class="form-label">Sumber Dana</label>
                            <input type="text" id="sumber_dana" name="sumber_dana"
                                   class="form-control @error('sumber_dana') is-invalid @enderror"
                                   value="{{ old('sumber_dana') }}" placeholder="Nama pemberi / sumber">
                            @error('sumber_dana')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" rows="3"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Isi keterangan tambahan (opsional)...">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Nominal (always shown for non-penjualan; hidden for penjualan) --}}
                    <div class="mb-4" id="nominal-wrapper">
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
                        <a href="{{ route('pemasukan.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const katInputs     = document.querySelectorAll('input[name="kategori"]');
    const jpInputs      = document.querySelectorAll('input[name="jenis_penjualan"]');
    const sectionSell   = document.getElementById('section-penjualan');
    const sectionLain   = document.getElementById('section-lainnya');
    const sectionDaerah = document.getElementById('section-daerah');
    const nominalWrap   = document.getElementById('nominal-wrapper');
    const nominalInput  = document.getElementById('nominal');
    const kgInput       = document.getElementById('kuantitas_kg');
    const hrgInput      = document.getElementById('harga_per_kg');
    const calcPreview   = document.getElementById('calc-preview');
    const calcResult    = document.getElementById('calc-result');
    const sectionKaryawan = document.getElementById('section-karyawan');
    const idKaryawanInput = document.getElementById('id_karyawan');
    const sectionSumberDana = document.getElementById('section-sumber-dana');
    const sumberDanaInput = document.getElementById('sumber_dana');

    function updateLayout() {
        const kat = document.querySelector('input[name="kategori"]:checked')?.value;
        const jp  = document.querySelector('input[name="jenis_penjualan"]:checked')?.value;

        if (kat === 'penjualan') {
            sectionSell.classList.remove('hidden');
            sectionLain.classList.add('hidden');
            nominalWrap.style.display = 'none';
            nominalInput.removeAttribute('required');
            // Daerah
            sectionDaerah.classList.toggle('hidden', jp !== 'daerah');
            sectionKaryawan.style.display = 'none';
            idKaryawanInput.removeAttribute('required');
        } else {
            sectionSell.classList.add('hidden');
            sectionLain.classList.remove('hidden');
            nominalWrap.style.display = '';
            nominalInput.setAttribute('required','required');
            
            if (kat === 'pelunasan_kasbon') {
                sectionKaryawan.style.display = '';
                idKaryawanInput.setAttribute('required','required');
                sectionSumberDana.style.display = 'none';
                sumberDanaInput.removeAttribute('required');
            } else {
                sectionKaryawan.style.display = 'none';
                idKaryawanInput.removeAttribute('required');
                sectionSumberDana.style.display = '';
                sumberDanaInput.setAttribute('required','required');
            }
        }
    }

    function calcNominal() {
        const kg  = parseFloat(kgInput.value)  || 0;
        const hrg = parseFloat(hrgInput.value) || 0;
        const total = kg * hrg;
        if (kg > 0 && hrg > 0) {
            nominalInput.value = Math.round(total);
            calcResult.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(total));
            calcPreview.style.display = '';
        } else {
            calcPreview.style.display = 'none';
        }
    }

    katInputs.forEach(inp => inp.addEventListener('change', updateLayout));
    jpInputs.forEach(inp => inp.addEventListener('change', updateLayout));
    kgInput.addEventListener('input', calcNominal);
    hrgInput.addEventListener('input', calcNominal);

    updateLayout();
    calcNominal();
});
</script>

@endsection
