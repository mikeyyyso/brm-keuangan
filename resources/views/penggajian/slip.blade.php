@extends('layouts.app')
@section('title', 'Slip Gaji — SI Keuangan BRM')
@section('content')



{{-- HEADER HALAMAN (screen) --}}
<div class="page-header d-print-none">
    <div>
        <h1 class="page-header-title">Slip Gaji</h1>
        <p class="page-header-sub mb-0">
            {{ \Carbon\Carbon::parse($periode)->translatedFormat('d F Y') }}
        </p>
    </div>
    @php
        $adaDiproses = $details->contains(function ($dt) {
            return $dt->penggajian->status === 'diproses';
        });
        $statusPenggajian = $adaDiproses ? 'diproses' : 'telah_dibayarkan';
    @endphp
    @if($statusPenggajian === 'telah_dibayarkan')
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Cetak / Simpan PDF
        </button>
    @endif
</div>

{{-- Slip cards (screen) --}}
<div class="row g-3 d-print-none">
    @foreach($details as $dt)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100" style="border-left: 3px solid var(--moss);">
                <div class="card-header py-2">
                    <div class="fw-bold" style="font-family:var(--font-display);">{{ $dt->karyawan->nama }}</div>
                    <div style="font-size:var(--text-xs);color:var(--ink-muted);">
                        @if($dt->penggajian->kategori === 'produksi') Karyawan Produksi
                        @elseif($dt->penggajian->kategori === 'sopir') Sopir
                        @elseif($dt->penggajian->kategori === 'kepala_gudang') Kepala Gudang
                        @else {{ ucfirst($dt->penggajian->kategori) }}
                        @endif
                    </div>
                </div>
                <div class="card-body py-3">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" style="font-size:var(--text-xs);">Nominal Kotor</td>
                            <td class="text-end nominal-display" style="font-size:var(--text-sm);">
                                Rp {{ number_format($dt->nominal_kotor, 0, ',', '.') }}
                            </td>
                        </tr>
                        @if($dt->potongan_kasbon > 0)
                        <tr>
                            <td class="text-brick" style="font-size:var(--text-xs);">Potongan Kasbon</td>
                            <td class="text-end text-brick nominal-display" style="font-size:var(--text-sm);">
                                &minus; Rp {{ number_format($dt->potongan_kasbon, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endif
                        <tr class="border-top">
                            <td class="fw-bold" style="font-size:var(--text-sm);">Diterima Bersih</td>
                            <td class="text-end fw-bold text-moss nominal-display">
                                Rp {{ number_format($dt->nominal_bersih, 0, ',', '.') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Print: slip table --}}
<div class="d-none d-print-block">
    @foreach($details as $index => $dt)
    <div class="slip-print-block" style="page-break-after: {{ $loop->last ? 'auto' : 'always' }}; font-family: sans-serif; padding: 1cm;">
        
        {{-- KOP SURAT --}}
        <div style="text-align:center; border-bottom: 2px solid #222; margin-bottom: 15pt; padding-bottom: 10pt;">
            <h2 style="margin:0; font-size: 16pt; font-weight: bold; letter-spacing: 1px;">BERKAH RAHAYU MANDIRI (BRM)</h2>
            <p style="margin:3px 0 0; font-size: 9pt; color:#555;">Jl. Raya Lintas Provinsi No. 45, Jawa Barat | Telp: (021) 8899-7766</p>
            <p style="margin:0; font-size: 9pt; color:#555;">Perusahaan Manufaktur Pakan Ternak Konsentrat</p>
        </div>

        <div style="text-align:center; margin-bottom: 20pt;">
            <h3 style="margin:0; font-size: 12pt; text-decoration: underline;">SLIP GAJI KARYAWAN</h3>
            <p style="margin:2px 0 0; font-size: 9pt;">Periode: <strong>{{ \Carbon\Carbon::parse($periode)->translatedFormat('d F Y') }}</strong></p>
        </div>

        {{-- INFO KARYAWAN --}}
        <div style="display:flex; justify-content:space-between; margin-bottom: 15pt;">
            <table style="width:100%; font-size: 10pt;">
                <tr>
                    <td style="width: 20%; padding: 3px 0;"><strong>Nama Karyawan</strong></td>
                    <td style="width: 2%; padding: 3px 0;">:</td>
                    <td style="padding: 3px 0;">{{ $dt->karyawan->nama }}</td>
                </tr>
                <tr>
                    <td style="padding: 3px 0;"><strong>Jabatan/Posisi</strong></td>
                    <td style="padding: 3px 0;">:</td>
                    <td style="padding: 3px 0;">
                        @if($dt->penggajian->kategori === 'produksi') Karyawan Produksi
                        @elseif($dt->penggajian->kategori === 'sopir') Sopir / Driver
                        @elseif($dt->penggajian->kategori === 'kepala_gudang') Kepala Gudang
                        @else {{ ucfirst($dt->penggajian->kategori) }}
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        {{-- RINCIAN --}}
        <table style="width:100%; border-collapse: collapse; font-size: 10pt; margin-bottom: 30pt;">
            <thead>
                <tr>
                    <th style="border-top: 1px solid #333; border-bottom: 1px solid #333; padding: 8px 0; text-align: left; width: 60%;">Keterangan</th>
                    <th style="border-top: 1px solid #333; border-bottom: 1px solid #333; padding: 8px 0; text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 8px 0;">Gaji / Nominal Kotor</td>
                    <td style="text-align: right; font-family: 'IBM Plex Mono', monospace;">Rp {{ number_format($dt->nominal_kotor, 0, ',', '.') }}</td>
                </tr>
                @if($dt->potongan_kasbon > 0)
                <tr>
                    <td style="padding: 8px 0; color: #c0392b;">Potongan Kasbon</td>
                    <td style="text-align: right; font-family: 'IBM Plex Mono', monospace; color: #c0392b;">&minus; Rp {{ number_format($dt->potongan_kasbon, 0, ',', '.') }}</td>
                </tr>
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <th style="border-top: 2px solid #333; border-bottom: 2px solid #333; padding: 10px 0; text-align: left; font-size: 11pt;">Total Diterima Bersih</th>
                    <th style="border-top: 2px solid #333; border-bottom: 2px solid #333; padding: 10px 0; text-align: right; font-size: 11pt; font-family: 'IBM Plex Mono', monospace;">Rp {{ number_format($dt->nominal_bersih, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>

        {{-- TTD --}}
        <div style="display:flex; justify-content: flex-end; font-size: 9pt;">
            <div style="text-align:center; width: 200px;">
                <p style="margin-bottom: 60px;">Disetujui Oleh,</p>
                <div style="border-bottom: 1px solid #333; margin-bottom: 3px;"></div>
                <p style="margin: 0; font-weight: bold;">Bagian Keuangan / Direksi</p>
            </div>
        </div>

        <div style="margin-top: 40pt; font-size: 8pt; color: #777; border-top: 1px dashed #ccc; padding-top: 10pt; text-align: center;">
            Dokumen ini dicetak otomatis oleh SI Keuangan BRM pada {{ date('d/m/Y H:i') }}.
        </div>
    </div>
    @endforeach
</div>

{{-- Summary total (screen) --}}
<div class="d-flex gap-2 mt-4 d-print-none">
    <a href="{{ route('penggajian.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali ke Penggajian
    </a>
    
    @if($statusPenggajian === 'diproses')
        <form method="POST" action="{{ route('penggajian.konfirmasi', $periode) }}">
            @csrf
            <button class="btn btn-success" type="submit"
                    onclick="return confirm('Konfirmasi pembayaran gaji tanggal {{ \Carbon\Carbon::parse($periode)->translatedFormat('d F Y') }}?')">
                <i class="bi bi-credit-card-2-front"></i> Konfirmasi Pembayaran
            </button>
        </form>
    @endif
</div>

@if(request('print') == 1 && $statusPenggajian === 'telah_dibayarkan')
<script>
    window.onload = function() {
        window.print();
    }
</script>
@endif

@endsection
