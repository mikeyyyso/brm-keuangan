@extends('layouts.app')
@section('title', 'Tarif & Upah — SI Keuangan BRM')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-header-title">Tarif & Upah</h1>
        <p class="page-header-sub mb-0">Kelola nominal tarif produksi dan perjalanan sopir</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahDaerahModal">
        <i class="bi bi-plus-lg"></i> Tambah Daerah
    </button>
</div>

{{-- Modal Tambah Daerah --}}
<div class="modal fade" id="tambahDaerahModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('tarif.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Rute Daerah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Daerah / Rute</label>
                    <input type="text" name="jenis" class="form-control"
                           placeholder="mis. Jakarta, Bandung..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nominal Tarif Perjalanan</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="nominal_tarif" class="form-control"
                               required min="0" placeholder="0">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="table-container">
    <div class="table-responsive">
        <table class="table mobile-cards">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Jenis / Rute</th>
                    <th class="text-end">Nominal Tarif</th>
                    <th class="text-end" style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($tarifs as $t)
                <tr>
                    <td data-label="Kategori">
                        @if($t->kategori === 'produksi')
                            <span class="badge badge-ochre-soft">Produksi</span>
                        @else
                            <span class="badge badge-moss-soft">Perjalanan</span>
                        @endif
                    </td>
                    <td data-label="Jenis" class="fw-semibold">{{ ucfirst($t->jenis) }}</td>
                    <td data-label="Nominal Tarif" class="text-end">
                        <div class="amount-chip">
                            <span class="nominal-prefix">Rp</span>{{ number_format($t->nominal_tarif, 0, ',', '.') }}
                        </div>
                        <span class="text-muted ms-1" style="font-size:var(--text-xs);">
                            {{ $t->kategori === 'produksi' ? '/ kg' : '/ perjalanan' }}
                        </span>
                    </td>
                    <td data-label="Aksi" class="text-end">
                        <a href="{{ route('tarif.edit', $t) }}"
                           class="btn btn-sm btn-light" title="Ubah tarif">
                            <i class="bi bi-pencil-fill"></i> Ubah
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
