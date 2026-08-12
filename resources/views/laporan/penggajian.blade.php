@extends('layouts.app')
@section('title', 'Laporan Penggajian — SI Keuangan BRM')
@section('content')

{{-- KOP SURAT CETAK --}}
<div class="d-none d-print-block print-kop">
    <h2>BERKAH RAHAYU MANDIRI (BRM)</h2>
    <p>Jl. Raya Lintas Provinsi No. 45, Jawa Barat &nbsp;|&nbsp; Telp: (021) 8899-7766</p>
    <p>Perusahaan Manufaktur Pakan Ternak Konsentrat</p>
</div>
<div class="d-none d-print-block print-doc-title">
    <h3>LAPORAN PENGGAJIAN KARYAWAN</h3>
    <p>Periode: <strong>{{ \Carbon\Carbon::parse($start)->translatedFormat('F Y') }}</strong>
        s.d. <strong>{{ \Carbon\Carbon::parse($end)->translatedFormat('F Y') }}</strong>
    </p>
</div>

{{-- HEADER HALAMAN (screen) --}}
<div class="page-header d-print-none">
    <div>
        <h1 class="page-header-title">Laporan Penggajian</h1>
        <p class="page-header-sub mb-0">Rekap penggajian karyawan per periode</p>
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
                <label class="form-label">Dari Bulan</label>
                <input type="month" name="start" value="{{ request('start', substr($start, 0, 7)) }}" class="form-control">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label">Sampai Bulan</label>
                <input type="month" name="end" value="{{ request('end', substr($end, 0, 7)) }}" class="form-control">
            </div>
            <div class="col-12 col-md-4 mt-2 mt-md-0 text-end text-md-start">
                <button type="submit" class="btn btn-primary w-100 w-md-auto"><i class="bi bi-funnel-fill"></i> Filter</button>
            </div>
        </div>
    </form>
</div>

{{-- Total summary (screen) --}}
@if($data->count() > 0)
<div class="d-flex align-items-center gap-3 mb-4 d-print-none">
    <div class="card py-3 px-4" style="display:inline-block;">
        <div style="font-size:var(--text-2xs);text-transform:uppercase;letter-spacing:0.07em;color:var(--ink-muted);margin-bottom:0.3rem;">Total Penggajian</div>
        <div class="amount-chip" style="font-size:var(--text-xl);">
            <span class="nominal-prefix" style="font-size:0.7em;">Rp</span>{{ number_format($total, 0, ',', '.') }}
        </div>
        <div style="font-size:var(--text-xs);color:var(--ink-muted);margin-top:0.25rem;">{{ $data->count() }} periode pembayaran</div>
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
                    <th>Periode</th>
                    <th>Kategori</th>
                    <th>Rincian Karyawan</th>
                    <th class="text-end">Total Nominal</th>
                </tr>
            </thead>
            <tbody>
            @forelse($data as $i => $d)
                <tr>
                    <td data-label="#">{{ $i + 1 }}</td>
                    <td data-label="Periode">{{ \Carbon\Carbon::parse($d->periode)->translatedFormat('d F Y') }}</td>
                    <td data-label="Kategori">
                        @if($d->kategori === 'produksi')
                            Karyawan Produksi
                        @elseif($d->kategori === 'sopir')
                            Sopir / Driver
                        @elseif($d->kategori === 'kepala_gudang')
                            Kepala Gudang
                        @else
                            {{ ucfirst($d->kategori) }}
                        @endif
                    </td>
                    <td data-label="Rincian Karyawan">
                        {{-- Screen: expandable accordion --}}
                        <div class="d-print-none">
                            <div class="accordion accordion-flush" id="acc{{ $d->id }}">
                                <div class="accordion-item border-0 bg-transparent">
                                    <h2 class="accordion-header">
                                        <button class="btn btn-sm btn-light py-1 px-2 accordion-button collapsed"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#col{{ $d->id }}"
                                                style="font-size:var(--text-xs);">
                                            <i class="bi bi-people-fill me-1"></i>{{ $d->details->count() }} karyawan
                                        </button>
                                    </h2>
                                    <div id="col{{ $d->id }}" class="accordion-collapse collapse">
                                        <div class="accordion-body p-0 pt-2">
                                            <ul class="list-unstyled mb-0" style="font-size:var(--text-xs);">
                                                @foreach($d->details as $det)
                                                <li class="mb-1 py-1 border-bottom" style="border-color:var(--border)!important;">
                                                    <strong>{{ $det->karyawan->nama }}</strong>:
                                                    Kotor Rp {{ number_format($det->nominal_kotor, 0, ',', '.') }}
                                                    @if($det->potongan_kasbon > 0)
                                                        <span class="text-brick">(-Rp {{ number_format($det->potongan_kasbon, 0, ',', '.') }})</span>
                                                    @endif
                                                    &rarr;
                                                    <span class="text-moss fw-semibold">Rp {{ number_format($det->nominal_bersih, 0, ',', '.') }}</span>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Print: inline list --}}
                        <div class="d-none d-print-block">
                            <ul style="margin:0;padding-left:1rem;font-size:8pt;">
                                @foreach($d->details as $det)
                                <li style="margin-bottom:2pt;">
                                    {{ $det->karyawan->nama }}:
                                    Rp {{ number_format($det->nominal_kotor, 0, ',', '.') }}
                                    @if($det->potongan_kasbon > 0)
                                        (-Rp {{ number_format($det->potongan_kasbon, 0, ',', '.') }})
                                    @endif
                                    = <strong>Rp {{ number_format($det->nominal_bersih, 0, ',', '.') }}</strong>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </td>
                    <td data-label="Total Nominal" class="text-end nominal-display fw-semibold">
                        Rp {{ number_format($d->nominal, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-people empty-state-icon"></i>
                            <div class="empty-state-title">Tidak ada data penggajian</div>
                            <p class="empty-state-desc">Tidak ada penggajian pada rentang waktu ini.</p>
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
