@extends('layouts.app')
@section('title', 'Master Karyawan — SI Keuangan BRM')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-header-title">Master Karyawan</h1>
        <p class="page-header-sub mb-0">Data karyawan aktif dan tidak aktif</p>
    </div>
    <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus"></i> Tambah Karyawan
    </a>
</div>

{{-- Filter pencarian --}}
<div class="filter-bar mb-4">
    <form method="GET" action="{{ route('karyawan.index') }}">
        <div class="row g-2 align-items-end">
            <div class="col-sm-auto col-md-5">
                <label class="form-label">Cari Karyawan</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Nama karyawan...">
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if(request('q'))
                <a href="{{ route('karyawan.index') }}" class="btn btn-light"><i class="bi bi-x-lg"></i></a>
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
                    <th>Nama Karyawan</th>
                    <th>Jenis Pekerjaan</th>
                    <th class="text-end">Gaji Tetap</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($karyawans as $k)
                <tr>
                    <td data-label="Nama" class="fw-semibold">{{ $k->nama }}</td>
                    <td data-label="Jenis Pekerjaan">
                        @if($k->jenis === 'produksi')
                            <span class="badge badge-neutral-soft">Produksi / Muat / Bongkar</span>
                        @elseif($k->jenis === 'sopir')
                            <span class="badge badge-ochre-soft">Sopir</span>
                        @elseif($k->jenis === 'kepala_gudang')
                            <span class="badge badge-moss-soft">Kepala Gudang</span>
                        @endif
                    </td>
                    <td data-label="Gaji Tetap" class="text-end">
                        @if($k->jenis === 'kepala_gudang' && $k->gaji_tetap)
                            <div class="amount-chip">
                                <span class="nominal-prefix">Rp</span>{{ number_format($k->gaji_tetap, 0, ',', '.') }}
                            </div>
                            <span class="text-muted ms-1" style="font-size:var(--text-xs);">/ bulan</span>
                        @else
                            <span class="text-muted" style="font-size:var(--text-xs);">Tarif Harian</span>
                        @endif
                    </td>
                    <td data-label="Status">
                        @if($k->status_aktif)
                            <span class="badge badge-moss-soft"><i class="bi bi-circle-fill" style="font-size:0.45rem;"></i> Aktif</span>
                        @else
                            <span class="badge badge-brick-soft"><i class="bi bi-circle-fill" style="font-size:0.45rem;"></i> Tidak Aktif</span>
                        @endif
                    </td>
                    <td data-label="Aksi" class="text-end">

                        <a href="{{ route('karyawan.edit', $k) }}"
                           class="btn btn-sm btn-light" title="Edit karyawan">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-person-x empty-state-icon"></i>
                            <div class="empty-state-title">Karyawan tidak ditemukan</div>
                            <p class="empty-state-desc">
                                @if(request('q'))
                                    Tidak ada karyawan dengan nama "{{ request('q') }}". <a href="{{ route('karyawan.index') }}">Lihat semua</a>
                                @else
                                    Belum ada data karyawan yang terdaftar.
                                @endif
                            </p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($karyawans->hasPages())
    <div class="card-footer">
        {{ $karyawans->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection
