@extends('layouts.app')
@section('title', 'Laporan Pemasukan — SI Keuangan BRM')
@section('content')

{{-- ══════════════════════════════════════════════════════════
     KOP SURAT CETAK (hanya muncul saat print)
══════════════════════════════════════════════════════════ --}}
<div class="d-none d-print-block print-kop">
    <h2>BERKAH RAHAYU MANDIRI (BRM)</h2>
    <p>Jl. Raya Lintas Provinsi No. 45, Jawa Barat &nbsp;|&nbsp; Telp: (021) 8899-7766</p>
    <p>Perusahaan Manufaktur Pakan Ternak Konsentrat</p>
</div>
<div class="d-none d-print-block print-doc-title">
    <h3>LAPORAN PEMASUKAN</h3>
    <p>Periode: <strong>{{ \Carbon\Carbon::parse($start)->translatedFormat('d F Y') }}</strong>
        s.d. <strong>{{ \Carbon\Carbon::parse($end)->translatedFormat('d F Y') }}</strong>
        @if(request('kategori')) &nbsp;|&nbsp; Kategori: {{ ucfirst(str_replace('_', ' ', request('kategori'))) }}@endif
    </p>
</div>

{{-- ══════════════════════════════════════════════════════════
     HEADER HALAMAN (screen)
══════════════════════════════════════════════════════════ --}}
<div class="page-header d-print-none">
    <div>
        <h1 class="page-header-title">Laporan Pemasukan</h1>
        <p class="page-header-sub mb-0">Data pemasukan terverifikasi</p>
    </div>
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer"></i> Cetak / Simpan PDF
    </button>
</div>

{{-- Filter (screen only) --}}
<div class="filter-bar mb-4 d-print-none">
    <form method="GET">
        <div class="row g-2 align-items-end">
            <div class="col-6 col-md-4">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start" value="{{ $start }}" class="form-control">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end" value="{{ $end }}" class="form-control">
            </div>
            <div class="col-12 col-md-4 d-flex align-items-end gap-2 mt-2 mt-md-0">
                <div class="flex-grow-1">
                    <label class="form-label d-md-none">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <option value="penjualan_lokal"  {{ request('kategori') === 'penjualan_lokal'  ? 'selected' : '' }}>Penjualan Lokal</option>
                        <option value="penjualan_daerah" {{ request('kategori') === 'penjualan_daerah' ? 'selected' : '' }}>Penjualan Daerah</option>
                        <option value="hibah"            {{ request('kategori') === 'hibah'            ? 'selected' : '' }}>Hibah</option>
                        <option value="tambah_modal"     {{ request('kategori') === 'tambah_modal'     ? 'selected' : '' }}>Tambah Modal</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel-fill"></i> Filter</button>
            </div>
        </div>
    </form>
</div>

{{-- Total summary (screen) --}}
@if($data->count() > 0)
<div class="d-flex align-items-center gap-3 mb-4 d-print-none">
    <div class="card py-3 px-4" style="display:inline-block;">
        <div style="font-size:var(--text-2xs);text-transform:uppercase;letter-spacing:0.07em;color:var(--ink-muted);margin-bottom:0.3rem;">Total Pemasukan Terverifikasi</div>
        <div class="amount-chip text-moss" style="font-size:var(--text-xl);">
            <span class="nominal-prefix" style="font-size:0.7em;">Rp</span>{{ number_format($total, 0, ',', '.') }}
        </div>
        <div style="font-size:var(--text-xs);color:var(--ink-muted);margin-top:0.25rem;">{{ $data->count() }} transaksi</div>
    </div>
</div>
@endif

{{-- Data table --}}
<div class="table-container">
    <div class="table-responsive">
        <table class="table mobile-cards">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Pelanggan / Sumber</th>
                    <th>Detail / Kuantitas</th>
                    <th class="text-end">Nominal</th>
                </tr>
            </thead>
            <tbody>
            @forelse($data as $i => $d)
                <tr>
                    <td data-label="#">{{ $i + 1 }}</td>
                    <td data-label="Tanggal">{{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d M Y') }}</td>
                    <td data-label="Kategori">
                        @if($d->kategori === 'penjualan' && $d->jenis_penjualan === 'lokal')
                            Penjualan Lokal
                        @elseif($d->kategori === 'penjualan' && $d->jenis_penjualan === 'daerah')
                            Penjualan Daerah
                        @elseif($d->kategori === 'hibah')
                            Hibah
                        @elseif($d->kategori === 'tambah_modal')
                            Tambah Modal
                        @else
                            {{ ucfirst($d->kategori) }}
                        @endif
                    </td>
                    <td data-label="Pelanggan / Sumber">
                        @if($d->kategori === 'penjualan')
                            {{ $d->nama_pelanggan }}
                        @else
                            {{ $d->sumber_dana }}
                        @endif
                    </td>
                    <td data-label="Detail / Kuantitas">
                        @if($d->kategori === 'penjualan')
                            {{ number_format($d->kuantitas_kg, 2, ',', '.') }} kg
                            @if($d->daerah_tujuan)
                                <div class="text-muted" style="font-size:var(--text-xs);">{{ $d->daerah_tujuan }}</div>
                            @endif
                        @else
                            {{ $d->keterangan ?: '—' }}
                        @endif
                    </td>
                    <td data-label="Nominal" class="text-end nominal-display fw-semibold">
                        Rp {{ number_format($d->nominal, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-inbox empty-state-icon"></i>
                            <div class="empty-state-title">Tidak ada data pemasukan</div>
                            <p class="empty-state-desc">Tidak ada pemasukan terverifikasi pada rentang waktu ini.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>
</div>

{{-- Tanda tangan cetak --}}
<div class="d-none d-print-block print-ttd">
    <div class="row">
        <div class="col-4 offset-8 print-ttd-box">
            <p>Mengetahui,<br>Bagian Keuangan</p>
            <div class="print-ttd-line"></div>
            <div class="print-ttd-name">{{ auth()->user()->nama }}</div>
        </div>
    </div>
    <div style="margin-top:2rem;font-size:8pt;color:#777;border-top:1px solid #ddd;padding-top:0.5rem;">
        Dicetak pada {{ date('d/m/Y H:i') }} &mdash; SI Keuangan BRM
    </div>
</div>

@endsection
