@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Proses Penggajian Harian</h4>
</div>

<div class="card border-0 shadow-sm col-md-8 mb-4">
    <div class="card-body p-4">
        <!-- Pengecekan Periode -->
        <form method="GET" action="{{ route('penggajian.create') }}" class="row g-2 align-items-center mb-4">
            <div class="col-auto">
                <input type="date" name="periode" value="{{ $periode }}" class="form-control border-0 bg-light">
            </div>
            <div class="col-auto">
                <button class="btn btn-secondary shadow-sm"><i class="bi bi-search me-1"></i> Cek Periode</button>
            </div>
        </form>

        <div class="p-3 bg-light rounded-3 border mb-4">
            <p class="mb-1 text-muted small text-uppercase fw-semibold">Ringkasan Biaya Operasional Hari Ini</p>
            <p class="mb-1">Total Biaya Produksi (giling+muat+bongkar) tanggal <strong>{{ $periode }}</strong>:
                <span class="fw-semibold text-dark">Rp {{ number_format($totalProduksi, 0, ',', '.') }}</span></p>
            <p class="mb-0">Total Upah Sopir tanggal <strong>{{ $periode }}</strong>:
                <span class="fw-semibold text-dark">Rp {{ number_format($totalSopir, 0, ',', '.') }}</span></p>
        </div>

            <style>
                .nav-pills .nav-link { color: var(--ink-muted); border-radius: var(--radius-md); margin-right: 0.5rem; transition: all 0.2s; }
                .nav-pills .nav-link:hover { background-color: var(--surface-hover); }
                .nav-pills .nav-link.active { background-color: var(--bs-primary, #b57d3c) !important; color: #fff !important; box-shadow: var(--shadow-sm); }
            </style>
            <!-- Nav Tabs -->
            <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold" id="pills-harian-tab" data-bs-toggle="pill" data-bs-target="#pills-harian" type="button" role="tab" aria-controls="pills-harian" aria-selected="true">Gaji Harian (Produksi & Sopir)</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="pills-bulanan-tab" data-bs-toggle="pill" data-bs-target="#pills-bulanan" type="button" role="tab" aria-controls="pills-bulanan" aria-selected="false">Gaji Bulanan (Kepala Gudang)</button>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <!-- Tab Harian -->
                <div class="tab-pane fade show active" id="pills-harian" role="tabpanel" aria-labelledby="pills-harian-tab">
                    @if($sudahDiprosesHarian)
                        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> Penggajian harian untuk tanggal <strong>{{ $periode }}</strong> sudah diproses sebelumnya.
                            <div class="mt-2">
                                <a href="{{ route('penggajian.slip', $periode) }}" class="btn btn-sm btn-outline-warning text-dark"><i class="bi bi-file-earmark-text me-1"></i> Lihat Rincian</a>
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ route('penggajian.store') }}" id="form-harian">
                            @csrf
                            <input type="hidden" name="periode" value="{{ $periode }}">
                            <input type="hidden" name="tipe_penggajian" value="harian">
                            
                            <!-- Karyawan Produksi -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label fw-bold text-dark mb-0">Pilih Karyawan Produksi yang Bekerja Hari Ini</label>
                                    @if($karyawanProduksi->isNotEmpty())
                                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-pilih-semua">Pilih Semua</button>
                                    @endif
                                </div>
                                @if($karyawanProduksi->isEmpty())
                                    <div class="text-muted small py-2"><i class="bi bi-exclamation-circle me-1"></i>Tidak ada karyawan produksi aktif. Silakan tambahkan di Master Karyawan.</div>
                                @else
                                    <div class="row row-cols-2 g-2 p-3 bg-light rounded-3 border">
                                        @foreach($karyawanProduksi as $kp)
                                            <div class="col">
                                                <div class="form-check">
                                                    <input class="form-check-input check-produksi" type="checkbox" name="karyawan_produksi[]" value="{{ $kp->id }}" id="produksi{{ $kp->id }}" checked>
                                                    <label class="form-check-label" for="produksi{{ $kp->id }}">
                                                        {{ $kp->nama }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="form-text text-primary mt-2">
                                        <i class="bi bi-info-circle me-1"></i>Total biaya produksi sebesar <strong>Rp {{ number_format($totalProduksi, 0, ',', '.') }}</strong> akan dibagi rata ke karyawan produksi yang dicentang.
                                    </div>
                                @endif
                            </div>

                            <!-- Sopir otomatis terdeteksi -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark d-block mb-2">Sopir yang Melakukan Perjalanan (Otomatis Terdeteksi)</label>
                                @if(empty($driverWages))
                                    <div class="p-3 bg-light rounded-3 border text-muted small"><i class="bi bi-exclamation-circle me-1"></i>Tidak ada driver yang melakukan perjalanan pada tanggal ini.</div>
                                @else
                                    <div class="p-3 bg-light rounded-3 border">
                                        <ul class="list-unstyled mb-0">
                                            @foreach($driverWages as $id => $data)
                                                <li class="d-flex justify-content-between align-items-center mb-1">
                                                    <span><i class="bi bi-person-fill text-muted me-1"></i>{{ $data['karyawan']->nama }}</span>
                                                    <span class="fw-semibold text-danger">Rp {{ number_format($data['total_upah'], 0, ',', '.') }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="form-text text-primary mt-2"><i class="bi bi-info-circle me-1"></i>Upah sopir dihitung otomatis berdasarkan data perjalanan pada menu Pengeluaran tanggal ini.</div>
                                @endif
                            </div>

                            <div class="mt-4">
                                <button class="btn btn-primary shadow-sm px-4" type="submit" id="btn-proses-harian" {{ ($totalProduksi > 0 && $karyawanProduksi->isEmpty()) ? 'disabled' : '' }}>
                                    <i class="bi bi-gear-fill me-1"></i> Proses & Simpan Gaji Harian
                                </button>
                                <a href="{{ route('penggajian.index') }}" class="btn btn-light ms-2">Batal</a>
                            </div>
                        </form>
                    @endif
                </div>

                <!-- Tab Bulanan -->
                <div class="tab-pane fade" id="pills-bulanan" role="tabpanel" aria-labelledby="pills-bulanan-tab">
                    @if($sudahDiprosesBulanan)
                        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> Gaji Kepala Gudang untuk bulan <strong>{{ date('F Y', strtotime($periode)) }}</strong> sudah diproses.
                        </div>
                    @else
                        <form method="POST" action="{{ route('penggajian.store') }}" id="form-bulanan">
                            @csrf
                            <input type="hidden" name="periode" value="{{ $periode }}">
                            <input type="hidden" name="tipe_penggajian" value="bulanan">
                            
                            <!-- Kepala Gudang -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark d-block mb-2">Pilih Kepala Gudang yang Menerima Gaji Bulan {{ date('F Y', strtotime($periode)) }}</label>
                                @if($karyawanGudang->isEmpty())
                                    <div class="text-muted small py-2"><i class="bi bi-exclamation-circle me-1"></i>Tidak ada Kepala Gudang aktif. Silakan tambahkan di Master Karyawan.</div>
                                @else
                                    <div class="p-3 bg-light rounded-3 border">
                                        @foreach($karyawanGudang as $kg)
                                            <div class="form-check mb-1">
                                                <input class="form-check-input check-bulanan" type="checkbox" name="karyawan_kepala_gudang[]" value="{{ $kg->id }}" id="gudang{{ $kg->id }}" checked>
                                                <label class="form-check-label d-flex justify-content-between align-items-center w-100" for="gudang{{ $kg->id }}">
                                                    <span>{{ $kg->nama }}</span>
                                                    <span class="text-muted small">Gaji Tetap: Rp {{ number_format($kg->gaji_tetap, 0, ',', '.') }} / bulan</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="form-text text-primary mt-2"><i class="bi bi-info-circle me-1"></i>Kepala gudang yang dicentang akan mendapatkan gaji tetap bulanan.</div>
                                @endif
                            </div>

                            <div class="mt-4">
                                <button class="btn btn-primary shadow-sm px-4" type="submit" id="btn-proses-bulanan" {{ $karyawanGudang->isEmpty() ? 'disabled' : '' }}>
                                    <i class="bi bi-gear-fill me-1"></i> Proses & Simpan Gaji Bulanan
                                </button>
                                <a href="{{ route('penggajian.index') }}" class="btn btn-light ms-2">Batal</a>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const formHarian = document.getElementById('form-harian');
    const formBulanan = document.getElementById('form-bulanan');
    const totalProduksi = {{ $totalProduksi }};

    const btnPilihSemua = document.getElementById('btn-pilih-semua');

    if (btnPilihSemua) {
        const checkboxes = document.querySelectorAll('.check-produksi');
        const allCheckedInit = Array.from(checkboxes).every(cb => cb.checked);
        btnPilihSemua.textContent = allCheckedInit ? 'Batal Pilih Semua' : 'Pilih Semua';

        btnPilihSemua.addEventListener('click', function() {
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            
            checkboxes.forEach(cb => {
                cb.checked = !allChecked;
            });
            
            this.textContent = allChecked ? 'Pilih Semua' : 'Batal Pilih Semua';
        });
    }

    if (formHarian) {
        formHarian.addEventListener('submit', function (e) {
            const checkedProduksi = document.querySelectorAll('.check-produksi:checked').length;
            
            // Validasi jika ada biaya produksi tapi tidak ada karyawan produksi yang dipilih
            if (totalProduksi > 0 && checkedProduksi === 0) {
                e.preventDefault();
                alert('Terdapat total biaya produksi sebesar Rp ' + totalProduksi.toLocaleString('id-ID') + '. Anda harus mencentang minimal 1 karyawan produksi yang bekerja hari ini untuk membagi rata upahnya.');
                return false;
            }
        });
    }
    
    if (formBulanan) {
        formBulanan.addEventListener('submit', function (e) {
            const checkedGudang = document.querySelectorAll('.check-bulanan:checked').length;
            if (checkedGudang === 0) {
                e.preventDefault();
                alert('Anda harus memilih minimal 1 Kepala Gudang untuk diproses gajinya.');
                return false;
            }
        });
    }
});
</script>
@endsection
