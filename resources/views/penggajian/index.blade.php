@extends('layouts.app')
@section('title', 'Data Penggajian — SI Keuangan BRM')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-header-title">Data Penggajian</h1>
        <p class="page-header-sub mb-0">Riwayat proses pembayaran gaji karyawan</p>
    </div>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-plus-lg"></i> Proses Penggajian
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('penggajian.create', ['tipe' => 'harian']) }}">Gaji Harian (Produksi & Sopir)</a></li>
            <li><a class="dropdown-item" href="{{ route('penggajian.create', ['tipe' => 'bulanan']) }}">Gaji Bulanan (Kep. Gudang)</a></li>
        </ul>
    </div>
</div>

{{-- Filter bulan --}}
<div class="filter-bar mb-4">
    <form method="GET">
        <div class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label">Bulan</label>
                <input type="month" name="bulan" class="form-control"
                       value="{{ $bulan }}" onchange="this.form.submit()">
            </div>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="table-container">
    <div class="table-responsive">
        <table class="table mobile-cards">
            <thead>
                <tr>
                    <th>Periode (Tanggal)</th>
                    <th>Rincian Penggajian</th>
                    <th class="text-end">Total Pembayaran</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($penggajians as $periode => $group)
                @php
                    $adaDiproses  = $group->contains('status', 'diproses');
                    $status       = $adaDiproses ? 'diproses' : 'telah_dibayarkan';
                    $totalNominal = $group->sum('nominal');
                @endphp
                <tr>
                    <td data-label="Periode" class="fw-semibold">
                        {{ \Carbon\Carbon::parse($periode)->translatedFormat('d F Y') }}
                    </td>
                    <td data-label="Rincian">
                        <ul class="list-unstyled mb-0" style="font-size:var(--text-xs);">
                            @foreach($group as $pg)
                                @if($pg->nominal > 0)
                                <li class="mb-1 d-flex align-items-center gap-2">
                                    @if($pg->kategori === 'produksi')
                                        <span class="badge badge-neutral-soft">Produksi</span>
                                    @elseif($pg->kategori === 'sopir')
                                        <span class="badge badge-ochre-soft">Sopir</span>
                                    @elseif($pg->kategori === 'kepala_gudang')
                                        <span class="badge badge-moss-soft">Kepala Gudang</span>
                                    @else
                                        <span class="badge badge-neutral-soft">{{ ucfirst($pg->kategori) }}</span>
                                    @endif
                                    <span class="nominal-display">Rp {{ number_format($pg->nominal, 0, ',', '.') }}</span>
                                    @if($pg->jumlah_karyawan_bekerja)
                                        <span class="text-muted">({{ $pg->jumlah_karyawan_bekerja }} orang)</span>
                                    @endif
                                </li>
                                @endif
                            @endforeach
                        </ul>
                    </td>
                    <td data-label="Total" class="text-end">
                        <div class="amount-chip fw-bold">
                            <span class="nominal-prefix">Rp</span>{{ number_format($totalNominal, 0, ',', '.') }}
                        </div>
                    </td>
                    <td data-label="Status">
                        @if($status === 'telah_dibayarkan')
                            <span class="badge badge-moss-soft"><i class="bi bi-check-circle-fill"></i> Telah Dibayarkan</span>
                        @else
                            <span class="badge badge-ochre-soft"><i class="bi bi-hourglass-split"></i> Diproses</span>
                        @endif
                    </td>
                    <td data-label="Aksi" class="text-end">
                        <div class="d-inline-flex gap-2">
                            @if($status === 'diproses')
                                <a href="{{ route('penggajian.slip', $periode) }}"
                                   class="btn btn-sm btn-light" title="Lihat Rincian Penggajian">
                                    <i class="bi bi-file-earmark-text"></i> Rincian
                                </a>
                            @else
                                <a href="{{ route('penggajian.slip', $periode) }}"
                                   class="btn btn-sm btn-light" title="Lihat Rincian Penggajian">
                                    <i class="bi bi-file-earmark-text"></i> Rincian
                                </a>
                                <button type="button" onclick="printSlip('{{ route('penggajian.slip', ['periode' => $periode, 'print' => 1]) }}')"
                                   class="btn btn-sm btn-primary" title="Cetak Slip Gaji">
                                    <i class="bi bi-printer"></i> Slip
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-people empty-state-icon"></i>
                            <div class="empty-state-title">Belum ada data penggajian</div>
                            <p class="empty-state-desc">Data penggajian untuk bulan ini belum ada.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function printSlip(url) {
    let iframe = document.getElementById('print-iframe');
    if (!iframe) {
        iframe = document.createElement('iframe');
        iframe.id = 'print-iframe';
        iframe.style.display = 'none';
        document.body.appendChild(iframe);
    }
    // We append the URL. The iframe will execute window.print() on load because of ?print=1
    iframe.src = url;
}
</script>
@endsection
