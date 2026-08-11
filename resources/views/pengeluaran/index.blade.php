@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Data Pengeluaran</h4>
    <a href="{{ route('pengeluaran.create') }}" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Transaksi</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <i class="bi bi-funnel text-muted ms-2"></i>
            </div>
            <div class="col-auto flex-grow-1 flex-md-grow-0">
                <select name="kategori" class="form-select border-0 bg-light" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <option value="bahan_baku" {{ request('kategori') == 'bahan_baku' ? 'selected' : '' }}>Bahan Baku</option>
                    <option value="biaya_produksi" {{ request('kategori') == 'biaya_produksi' ? 'selected' : '' }}>Biaya Produksi</option>
                    <option value="upah_sopir" {{ request('kategori') == 'upah_sopir' ? 'selected' : '' }}>Upah Sopir</option>
                    <option value="operasional_lain" {{ request('kategori') == 'operasional_lain' ? 'selected' : '' }}>Operasional Lain</option>
                </select>
            </div>
        </form>
    </div>
</div>

<div class="card border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-transparent mobile-cards mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Detail</th>
                        <th>Nominal</th>
                        <th>Dicatat oleh</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($pengeluarans as $p)
                    <tr>
                        <td data-label="Tanggal">{{ $p->tanggal }}</td>
                        <td data-label="Kategori"><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $p->kategori)) }}</span></td>
                        <td data-label="Detail">
                            @if($p->kategori === 'biaya_produksi')
                                {{ ucfirst($p->jenis_produksi) }} &mdash; {{ $p->jumlah_kg }} kg
                            @elseif($p->kategori === 'upah_sopir')
                                Perjalanan: {{ ucfirst($p->jenis_perjalanan) }}
                            @else
                                {{ $p->keterangan ?? '-' }}
                            @endif
                        </td>
                        <td data-label="Nominal" class="fw-semibold text-danger">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                        <td data-label="Dicatat oleh"><i class="bi bi-person-circle text-muted me-1"></i>{{ $p->user->nama }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengeluarans->hasPages())
    <div class="card-footer bg-white border-top-0 pt-3 pb-3">
        {{ $pengeluarans->links() }}
    </div>
    @endif
</div>
@endsection
