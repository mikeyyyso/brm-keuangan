@extends('layouts.app')
@section('title', 'Kasbon Karyawan — SI Keuangan BRM')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-header-title">Kasbon Karyawan</h1>
        <p class="page-header-sub mb-0">Catatan pinjaman karyawan & sisa hutang</p>
    </div>
    <a href="{{ route('kasbon.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Catat Pinjaman
    </a>
</div>

{{-- Filter karyawan --}}
<div class="filter-bar mb-4">
    <form method="GET" action="{{ route('kasbon.index') }}">
        <div class="row g-2 align-items-end">
            <div class="col-sm-auto col-md-4">
                <label class="form-label">Karyawan</label>
                <select name="karyawan_id" class="form-select">
                    <option value="">Semua Karyawan</option>
                    @foreach($karyawans as $k)
                        <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }} ({{ ucfirst($k->jenis) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>
                @if(request('karyawan_id'))
                <a href="{{ route('kasbon.index') }}" class="btn btn-light" title="Reset">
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
                    <th>Tanggal Pinjam</th>
                    <th>Nama Karyawan</th>
                    <th>Jenis Pekerjaan</th>
                    <th class="text-end">Nominal Pinjam</th>
                    <th class="text-end">Sisa Kasbon</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse($kasbons as $kb)
                <tr>
                    <td data-label="Tanggal Pinjam">
                        <span class="fw-semibold">{{ \Carbon\Carbon::parse($kb->tanggal)->format('d M Y') }}</span>
                    </td>
                    <td data-label="Nama Karyawan" class="fw-semibold">{{ $kb->karyawan->nama }}</td>
                    <td data-label="Jenis Pekerjaan">
                        @if($kb->karyawan->jenis === 'produksi')
                            <span class="badge badge-neutral-soft">Produksi</span>
                        @elseif($kb->karyawan->jenis === 'sopir')
                            <span class="badge badge-ochre-soft">Sopir</span>
                        @elseif($kb->karyawan->jenis === 'kepala_gudang')
                            <span class="badge badge-moss-soft">Kepala Gudang</span>
                        @endif
                    </td>
                    <td data-label="Nominal Pinjam" class="text-end">
                        <div class="amount-chip">
                            <span class="nominal-prefix">Rp</span>{{ number_format($kb->nominal, 0, ',', '.') }}
                        </div>
                    </td>
                    <td data-label="Sisa Kasbon" class="text-end">
                        @if($kb->sisa <= 0)
                            <div class="amount-chip text-moss">
                                <span class="nominal-prefix">Rp</span>0
                            </div>
                        @else
                            <div class="amount-chip text-brick">
                                <span class="nominal-prefix">Rp</span>{{ number_format($kb->sisa, 0, ',', '.') }}
                            </div>
                        @endif
                    </td>
                    <td data-label="Keterangan">
                        <span class="text-muted" style="font-size:var(--text-xs);">{{ $kb->keterangan ?? '—' }}</span>
                    </td>
                    <td data-label="Status">
                        @if($kb->sisa <= 0)
                            <span class="badge badge-moss-soft"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                        @else
                            <span class="badge badge-brick-soft"><i class="bi bi-clock-history"></i> Belum Lunas</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="bi bi-cash-coin empty-state-icon"></i>
                            <div class="empty-state-title">Belum ada catatan kasbon</div>
                            <p class="empty-state-desc">
                                @if(request('karyawan_id'))
                                    Karyawan ini belum memiliki catatan kasbon. <a href="{{ route('kasbon.index') }}">Lihat semua</a>
                                @else
                                    Belum ada pinjaman kasbon yang tercatat.
                                @endif
                            </p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($kasbons->hasPages())
    <div class="card-footer">
        {{ $kasbons->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection
