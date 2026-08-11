@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Data Pemasukan</h4>
    @if(auth()->user()->isPemilik())
        <a href="{{ route('pemasukan.create') }}" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Transaksi</a>
    @endif
</div>

<div class="card border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-transparent mobile-cards mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Pelanggan</th>
                        <th>Kg</th>
                        <th>Daerah</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($pemasukans as $p)
                    <tr>
                        <td data-label="Tanggal">{{ $p->tanggal }}</td>
                        <td data-label="Jenis">{{ ucfirst($p->jenis_penjualan) }}</td>
                        <td data-label="Pelanggan">{{ $p->nama_pelanggan }}</td>
                        <td data-label="Kg">{{ $p->kuantitas_kg }}</td>
                        <td data-label="Daerah">{{ $p->daerah_tujuan ?? '-' }}</td>
                        <td data-label="Nominal" class="fw-semibold text-dark">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                        <td data-label="Status">
                            @if($p->status === 'terverifikasi')
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Terverifikasi</span>
                            @elseif($p->status === 'perlu_diperbaiki')
                                <span class="badge bg-danger"><i class="bi bi-exclamation-triangle"></i> Perlu Diperbaiki</span>
                                <div class="small text-danger mt-1"><i class="bi bi-info-circle"></i> {{ $p->catatan_penolakan }}</div>
                            @else
                                <span class="badge bg-secondary"><i class="bi bi-clock"></i> Belum Diverifikasi</span>
                            @endif
                        </td>
                        <td data-label="Aksi" class="text-end">
                            @if(auth()->user()->isBagianKeuangan() && $p->status === 'belum_diverifikasi')
                                <form method="POST" action="{{ route('pemasukan.verifikasi', $p) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-icon btn-success shadow-sm" title="Verifikasi"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <button class="btn btn-sm btn-icon btn-danger shadow-sm ms-1" data-bs-toggle="modal" data-bs-target="#tolakModal{{ $p->id }}" title="Tolak"><i class="bi bi-x-lg"></i></button>

                                <div class="modal fade" id="tolakModal{{ $p->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="POST" action="{{ route('pemasukan.tolak', $p) }}" class="modal-content border-0 shadow text-start">
                                            @csrf
                                            <div class="modal-header border-bottom-0">
                                                <h5 class="modal-title fw-bold">Tolak Transaksi</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <label class="form-label fw-semibold">Catatan Penolakan</label>
                                                <textarea name="catatan_penolakan" class="form-control" rows="3" required placeholder="Jelaskan alasan penolakan..."></textarea>
                                            </div>
                                            <div class="modal-footer border-top-0">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Kirim Penolakan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                            @if(auth()->user()->isPemilik() && $p->status === 'perlu_diperbaiki' && $p->id_user === auth()->id())
                                <a href="{{ route('pemasukan.edit', $p) }}" class="btn btn-sm btn-icon btn-warning shadow-sm" title="Perbaiki"><i class="bi bi-pencil-fill"></i></a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pemasukans->hasPages())
    <div class="card-footer bg-white border-top-0 pt-3 pb-3">
        {{ $pemasukans->links() }}
    </div>
    @endif
</div>
@endsection
