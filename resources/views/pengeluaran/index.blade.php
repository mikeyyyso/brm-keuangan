@extends('layouts.app')
@section('title', 'Data Pengeluaran — SI Keuangan BRM')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-header-title">Pengeluaran</h1>
        <p class="page-header-sub mb-0">Daftar semua transaksi pengeluaran</p>
    </div>
    <a href="{{ route('pengeluaran.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Transaksi
    </a>
</div>

{{-- Filter --}}
<div class="filter-bar mb-4">
    <form method="GET" action="{{ route('pengeluaran.index') }}">
        <div class="row g-2 mb-2">
            <div class="col-6 col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" class="form-control"
                       value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" class="form-control"
                       value="{{ request('tanggal_sampai') }}">
            </div>
        </div>
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    <option value="bahan_baku"       {{ request('kategori') === 'bahan_baku'       ? 'selected' : '' }}>Bahan Baku</option>
                    <option value="biaya_produksi"   {{ request('kategori') === 'biaya_produksi'   ? 'selected' : '' }}>Biaya Produksi</option>
                    <option value="upah_sopir"       {{ request('kategori') === 'upah_sopir'       ? 'selected' : '' }}>Upah Sopir</option>
                    <option value="operasional_lain" {{ request('kategori') === 'operasional_lain' ? 'selected' : '' }}>Operasional Lain</option>
                </select>
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>
                @if(request()->hasAny(['tanggal_dari','tanggal_sampai','kategori']))
                <a href="{{ route('pengeluaran.index') }}" class="btn btn-light" title="Reset filter">
                    <i class="bi bi-x-lg"></i>
                </a>
                @endif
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
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Detail</th>
                    <th class="text-end">Nominal</th>
                    <th>Dicatat oleh</th>
                </tr>
            </thead>
            <tbody>
            @forelse($pengeluarans as $p)
                <tr>
                    <td data-label="Tanggal">
                        <span class="fw-semibold">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</span>
                    </td>
                    <td data-label="Kategori">
                        @php
                            $katMap = [
                                'bahan_baku'       => ['label'=>'Bahan Baku',       'class'=>'badge-neutral-soft'],
                                'biaya_produksi'   => ['label'=>'Biaya Produksi',   'class'=>'badge-ochre-soft'],
                                'upah_sopir'       => ['label'=>'Upah Sopir',       'class'=>'badge-moss-soft'],
                                'operasional_lain' => ['label'=>'Operasional Lain', 'class'=>'badge-neutral-soft'],
                            ];
                            $kat = $katMap[$p->kategori] ?? ['label'=>ucfirst(str_replace('_',' ',$p->kategori)), 'class'=>'badge-neutral-soft'];
                        @endphp
                        <span class="badge {{ $kat['class'] }}">{{ $kat['label'] }}</span>
                    </td>
                    <td data-label="Detail">
                        @if($p->kategori === 'biaya_produksi')
                            {{ ucfirst($p->jenis_produksi) }} &mdash;
                            <span class="nominal-display">{{ number_format($p->jumlah_kg, 2, ',', '.') }}</span>
                            <span class="text-muted" style="font-size:var(--text-xs);">kg</span>
                        @elseif($p->kategori === 'upah_sopir')
                            Perjalanan: <strong>{{ ucfirst($p->jenis_perjalanan) }}</strong>
                            @if($p->karyawan)
                            <div class="text-muted mt-1" style="font-size:var(--text-xs);">
                                <i class="bi bi-person-fill me-1"></i>Sopir: {{ $p->karyawan->nama }}
                            </div>
                            @endif
                        @else
                            {{ $p->keterangan ?? '—' }}
                        @endif
                    </td>
                    <td data-label="Nominal" class="text-end">
                        <div class="amount-chip text-brick">
                            <span class="nominal-prefix">Rp</span>{{ number_format($p->nominal, 0, ',', '.') }}
                        </div>
                    </td>
                    <td data-label="Dicatat oleh">
                        <span style="font-size:var(--text-xs);color:var(--ink-muted);">
                            <i class="bi bi-person-circle me-1"></i>{{ $p->user->nama }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-inbox empty-state-icon"></i>
                            <div class="empty-state-title">Tidak ada data pengeluaran</div>
                            <p class="empty-state-desc">
                                @if(request()->hasAny(['tanggal_dari','tanggal_sampai','kategori']))
                                    Tidak ada transaksi yang cocok. <a href="{{ route('pengeluaran.index') }}">Reset filter</a>
                                @else
                                    Belum ada transaksi pengeluaran yang tercatat.
                                @endif
                            </p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($pengeluarans->hasPages())
    <div class="card-footer">
        {{ $pengeluarans->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection
