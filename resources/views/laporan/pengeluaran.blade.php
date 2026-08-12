@extends('layouts.app')
@section('title', 'Laporan Pengeluaran — SI Keuangan BRM')
@section('content')

{{-- KOP SURAT CETAK --}}
<div class="d-none d-print-block print-kop">
    <h2>BERKAH RAHAYU MANDIRI (BRM)</h2>
    <p>Jl. Raya Lintas Provinsi No. 45, Jawa Barat &nbsp;|&nbsp; Telp: (021) 8899-7766</p>
    <p>Perusahaan Manufaktur Pakan Ternak Konsentrat</p>
</div>
<div class="d-none d-print-block print-doc-title">
    <h3>LAPORAN PENGELUARAN</h3>
    <p>Periode: <strong>{{ \Carbon\Carbon::parse($start)->translatedFormat('d F Y') }}</strong>
        s.d. <strong>{{ \Carbon\Carbon::parse($end)->translatedFormat('d F Y') }}</strong>
        @if(request('kategori')) &nbsp;|&nbsp; Kategori: {{ ucfirst(str_replace('_', ' ', request('kategori'))) }}@endif
    </p>
</div>

{{-- HEADER HALAMAN (screen) --}}
<div class="page-header d-print-none">
    <div>
        <h1 class="page-header-title">Laporan Pengeluaran</h1>
        <p class="page-header-sub mb-0">Rekap seluruh transaksi pengeluaran</p>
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
                        <option value="bahan_baku"       {{ request('kategori') === 'bahan_baku'       ? 'selected' : '' }}>Bahan Baku</option>
                        <option value="biaya_produksi"   {{ request('kategori') === 'biaya_produksi'   ? 'selected' : '' }}>Biaya Produksi</option>
                        <option value="upah_sopir"       {{ request('kategori') === 'upah_sopir'       ? 'selected' : '' }}>Upah Sopir</option>
                        <option value="operasional_lain" {{ request('kategori') === 'operasional_lain' ? 'selected' : '' }}>Operasional Lain</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel-fill"></i> Filter</button>
            </div>
        </div>
    </form>
</div>

{{-- Summary cards (screen) --}}
@if($data->count() > 0)
<div class="row g-3 mb-4 d-print-none">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-label">Total Pengeluaran</div>
            <div class="stat-value text-brick">
                <span class="nominal-prefix">Rp</span>{{ number_format($total, 0, ',', '.') }}
            </div>
            <div style="font-size:var(--text-xs);color:var(--ink-muted);margin-top:0.3rem;">{{ $data->count() }} transaksi</div>
        </div>
    </div>
    @if(!request('kategori'))
        @foreach($totalPerKategori as $kat => $jumlah)
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card" style="padding:1rem 1.25rem;">
                <div class="stat-label">{{ ucfirst(str_replace('_', ' ', $kat)) }}</div>
                <div class="nominal-display fw-semibold text-brick" style="font-size:var(--text-lg);">
                    Rp {{ number_format($jumlah, 0, ',', '.') }}
                </div>
            </div>
        </div>
        @endforeach
    @endif
</div>

{{-- Summary per kategori untuk cetak --}}
@if(!request('kategori'))
<div class="d-none d-print-block mb-3" style="border:1px solid #ccc;padding:0.5rem 1rem;border-radius:4px;">
    <div style="font-weight:bold;font-size:9pt;margin-bottom:5pt;">Rekap per Kategori:</div>
    <table style="width:100%;font-size:9pt;">
        @foreach($totalPerKategori as $kat => $jumlah)
        <tr>
            <td style="padding:2pt 0;">{{ ucfirst(str_replace('_', ' ', $kat)) }}</td>
            <td style="text-align:right;font-family:'IBM Plex Mono',monospace;padding:2pt 0;">Rp {{ number_format($jumlah, 0, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr style="border-top:1px solid #999;font-weight:bold;">
            <td style="padding:3pt 0;">TOTAL</td>
            <td style="text-align:right;font-family:'IBM Plex Mono',monospace;padding:3pt 0;">Rp {{ number_format($total, 0, ',', '.') }}</td>
        </tr>
    </table>
</div>
@endif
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
                    <th>Rincian Detail</th>
                    <th class="text-end">Nominal</th>
                </tr>
            </thead>
            <tbody>
            @forelse($data as $i => $d)
                <tr>
                    <td data-label="#">{{ $i + 1 }}</td>
                    <td data-label="Tanggal">{{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d M Y') }}</td>
                    <td data-label="Kategori">{{ ucfirst(str_replace('_', ' ', $d->kategori)) }}</td>
                    <td data-label="Rincian">
                        @if($d->kategori === 'biaya_produksi')
                            {{ ucfirst($d->jenis_produksi) }} &mdash; {{ number_format($d->jumlah_kg, 2, ',', '.') }} kg
                        @elseif($d->kategori === 'upah_sopir')
                            Perjalanan: {{ ucfirst($d->jenis_perjalanan) }}
                            @if($d->karyawan)
                                &mdash; Sopir: {{ $d->karyawan->nama }}
                            @endif
                        @else
                            {{ $d->keterangan ?? '—' }}
                        @endif
                    </td>
                    <td data-label="Nominal" class="text-end nominal-display fw-semibold">
                        Rp {{ number_format($d->nominal, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-inbox empty-state-icon"></i>
                            <div class="empty-state-title">Tidak ada data pengeluaran</div>
                            <p class="empty-state-desc">Tidak ada pengeluaran pada rentang waktu ini.</p>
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
