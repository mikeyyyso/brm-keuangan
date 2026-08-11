@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Data Tarif & Upah</h4>
</div>

<div class="card border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-transparent mobile-cards mb-0">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th>Nominal Tarif</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($tarifs as $t)
                    <tr>
                        <td data-label="Kategori">
                            <span class="badge {{ $t->kategori == 'produksi' ? 'bg-primary' : 'bg-info text-dark' }}">{{ ucfirst($t->kategori) }}</span>
                        </td>
                        <td data-label="Jenis">{{ ucfirst($t->jenis) }}</td>
                        <td data-label="Nominal Tarif" class="fw-semibold">
                            Rp {{ number_format($t->nominal_tarif, 0, ',', '.') }} <span class="text-muted small fw-normal">{{ $t->kategori == 'produksi' ? '/ kg' : '/ perjalanan' }}</span>
                        </td>
                        <td data-label="Aksi">
                            <a href="{{ route('tarif.edit', $t) }}" class="btn btn-sm btn-warning shadow-sm text-dark" title="Ubah Tarif"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
