@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Perbaiki Transaksi Pemasukan</h4>
</div>

<div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
    <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Catatan dari Bagian Keuangan:</strong> {{ $pemasukan->catatan_penolakan }}
</div>

<div class="card border-0 shadow-sm col-md-8">
    <form method="POST" action="{{ route('pemasukan.update', $pemasukan) }}" class="card-body p-4">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label class="form-label fw-semibold mb-2">Kategori Pemasukan</label>
            <div class="btn-group-segmented w-100" role="group" aria-label="Kategori Pemasukan">
                <input type="radio" class="btn-check" name="kategori" id="kategori_penjualan" value="penjualan" {{ old('kategori', $pemasukan->kategori) == 'penjualan' ? 'checked' : '' }}>
                <label class="btn w-100" for="kategori_penjualan">Penjualan</label>

                <input type="radio" class="btn-check" name="kategori" id="kategori_hibah" value="hibah" {{ old('kategori', $pemasukan->kategori) == 'hibah' ? 'checked' : '' }}>
                <label class="btn w-100" for="kategori_hibah">Hibah</label>

                <input type="radio" class="btn-check" name="kategori" id="kategori_modal" value="tambah_modal" {{ old('kategori', $pemasukan->kategori) == 'tambah_modal' ? 'checked' : '' }}>
                <label class="btn w-100" for="kategori_modal">Tambah Modal</label>

                <input type="radio" class="btn-check" name="kategori" id="kategori_kasbon" value="pelunasan_kasbon" {{ old('kategori', $pemasukan->kategori) == 'pelunasan_kasbon' ? 'checked' : '' }}>
                <label class="btn w-100" for="kategori_kasbon">Kasbon Tunai</label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $pemasukan->tanggal }}" required>
        </div>

        <style>
            .dynamic-wrapper {
                overflow: hidden;
                transition: height 0.2s ease-in-out, opacity 0.2s ease-in-out;
                height: 0;
                opacity: 0;
            }
            .dynamic-wrapper.active {
                opacity: 1;
            }
        </style>

        <!-- Bagian Field untuk PENJUALAN -->
        <div id="wrapper_penjualan" class="dynamic-wrapper">
            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Penjualan</label>
                <select name="jenis_penjualan" id="jenis_penjualan" class="form-select">
                    <option value="lokal" {{ old('jenis_penjualan', $pemasukan->jenis_penjualan) == 'lokal' ? 'selected' : '' }}>Lokal</option>
                    <option value="daerah" {{ old('jenis_penjualan', $pemasukan->jenis_penjualan) == 'daerah' ? 'selected' : '' }}>Daerah</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Daerah Tujuan <span class="text-muted small fw-normal">(isi jika penjualan daerah)</span></label>
                <input type="text" name="daerah_tujuan" class="form-control" value="{{ old('daerah_tujuan', $pemasukan->daerah_tujuan) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan', $pemasukan->nama_pelanggan) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Kuantitas (kg)</label>
                <input type="number" step="0.01" name="kuantitas_kg" id="kuantitas_kg" class="form-control" value="{{ old('kuantitas_kg', $pemasukan->kuantitas_kg) }}">
            </div>
        </div>

        <!-- Bagian Field untuk HIBAH / TAMBAH MODAL / PELUNASAN KASBON -->
        <div id="wrapper_non_penjualan" class="dynamic-wrapper">
            <div class="mb-3" id="wrapper_karyawan" style="display:none;">
                <label for="id_karyawan" class="form-label fw-semibold">Karyawan</label>
                <select name="id_karyawan" id="id_karyawan" class="form-select">
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach($karyawans as $k)
                        <option value="{{ $k->id }}" {{ old('id_karyawan', $pemasukan->id_karyawan) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3" id="wrapper_sumber_dana">
                <label class="form-label fw-semibold" id="label_sumber_dana">Sumber Dana</label>
                <input type="text" name="sumber_dana" id="sumber_dana" class="form-control" value="{{ old('sumber_dana', $pemasukan->sumber_dana) }}" placeholder="mis. Hibah Yayasan Peduli / Investasi Pemilik B">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Keterangan Tambahan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan bebas...">{{ old('keterangan', $pemasukan->keterangan) }}</textarea>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nominal Pemasukan (Rp)</label>
            <input type="number" step="1" name="nominal" class="form-control" value="{{ old('nominal', $pemasukan->nominal) }}" required>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary shadow-sm px-4"><i class="bi bi-save me-1"></i> Simpan Perbaikan</button>
            <a href="{{ route('pemasukan.index') }}" class="btn btn-light ms-2">Batal</a>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var radios = document.querySelectorAll('input[name="kategori"]');
    var wrapperPenjualan = document.getElementById('wrapper_penjualan');
    var wrapperNonPenjualan = document.getElementById('wrapper_non_penjualan');
    
    var inputNamaPelanggan = document.getElementById('nama_pelanggan');
    var inputKuantitas = document.getElementById('kuantitas_kg');
    var inputSumberDana = document.getElementById('sumber_dana');
    var labelSumberDana = document.getElementById('label_sumber_dana');
    var wrapperKaryawan = document.getElementById('wrapper_karyawan');
    var inputKaryawan = document.getElementById('id_karyawan');
    var wrapperSumberDana = document.getElementById('wrapper_sumber_dana');

    function animateHeight(element, show) {
        if (show) {
            element.style.display = 'block';
            let height = element.scrollHeight + 'px';
            element.style.height = height;
            element.classList.add('active');
            
            setTimeout(function() {
                element.style.height = 'auto';
            }, 200);
        } else {
            element.style.height = element.scrollHeight + 'px';
            element.classList.remove('active');
            element.offsetHeight; 
            element.style.height = '0px';
            setTimeout(function() {
                element.style.display = 'none';
            }, 200);
        }
    }

    function adjustFields(kategori) {
        if (kategori === 'penjualan') {
            if (!wrapperPenjualan.classList.contains('active')) {
                animateHeight(wrapperPenjualan, true);
                if (wrapperNonPenjualan.classList.contains('active')) animateHeight(wrapperNonPenjualan, false);
            }
            
            inputNamaPelanggan.setAttribute('required', 'required');
            inputKuantitas.setAttribute('required', 'required');
            inputSumberDana.removeAttribute('required');
        } else {
            if (!wrapperNonPenjualan.classList.contains('active')) {
                animateHeight(wrapperNonPenjualan, true);
                if (wrapperPenjualan.classList.contains('active')) animateHeight(wrapperPenjualan, false);
            }
            
            inputNamaPelanggan.removeAttribute('required');
            inputKuantitas.removeAttribute('required');

            if (kategori === 'hibah') {
                labelSumberDana.textContent = 'Sumber Dana (Pemberi Hibah)';
                inputSumberDana.setAttribute('placeholder', 'mis. Hibah Bantuan Usaha Mikro');
            } else if (kategori === 'tambah_modal') {
                labelSumberDana.textContent = 'Pemberi Modal / Investor';
                inputSumberDana.setAttribute('placeholder', 'mis. Penambahan Modal Bapak Didin');
            } else {
                labelSumberDana.textContent = 'Sumber Dana';
                inputSumberDana.setAttribute('placeholder', 'mis. Pembayaran tunai');
            }

            if (kategori === 'pelunasan_kasbon') {
                wrapperKaryawan.style.display = 'block';
                inputKaryawan.setAttribute('required', 'required');
                wrapperSumberDana.style.display = 'none';
                inputSumberDana.removeAttribute('required');
            } else {
                wrapperKaryawan.style.display = 'none';
                inputKaryawan.removeAttribute('required');
                wrapperSumberDana.style.display = 'block';
                inputSumberDana.setAttribute('required', 'required');
            }
        }
    }

    radios.forEach(radio => {
        radio.addEventListener('change', function () {
            if (this.checked) adjustFields(this.value);
        });
    });

    var initialVal = document.querySelector('input[name="kategori"]:checked').value;
    if (initialVal === 'penjualan') {
        wrapperPenjualan.style.height = 'auto';
        wrapperPenjualan.classList.add('active');
        wrapperPenjualan.style.display = 'block';
        wrapperNonPenjualan.style.height = '0px';
        wrapperNonPenjualan.classList.remove('active');
        wrapperNonPenjualan.style.display = 'none';
        
        inputNamaPelanggan.setAttribute('required', 'required');
        inputKuantitas.setAttribute('required', 'required');
        inputSumberDana.removeAttribute('required');
    } else {
        wrapperNonPenjualan.style.height = 'auto';
        wrapperNonPenjualan.classList.add('active');
        wrapperNonPenjualan.style.display = 'block';
        wrapperPenjualan.style.height = '0px';
        wrapperPenjualan.classList.remove('active');
        wrapperPenjualan.style.display = 'none';
        
        inputNamaPelanggan.removeAttribute('required');
        inputKuantitas.removeAttribute('required');
        
        
        if (initialVal === 'hibah') {
            labelSumberDana.textContent = 'Sumber Dana (Pemberi Hibah)';
        } else if (initialVal === 'tambah_modal') {
            labelSumberDana.textContent = 'Pemberi Modal / Investor';
        } else {
            labelSumberDana.textContent = 'Sumber Dana';
        }

        if (initialVal === 'pelunasan_kasbon') {
            wrapperKaryawan.style.display = 'block';
            inputKaryawan.setAttribute('required', 'required');
            wrapperSumberDana.style.display = 'none';
            inputSumberDana.removeAttribute('required');
        } else {
            wrapperKaryawan.style.display = 'none';
            inputKaryawan.removeAttribute('required');
            wrapperSumberDana.style.display = 'block';
            inputSumberDana.setAttribute('required', 'required');
        }
    }
});
</script>
@endsection
