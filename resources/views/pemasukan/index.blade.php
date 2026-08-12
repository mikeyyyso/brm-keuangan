@extends('layouts.app')
@section('title', 'Data Pemasukan — SI Keuangan BRM')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-header-title">Pemasukan</h1>
        <p class="page-header-sub mb-0">Daftar semua transaksi pemasukan</p>
    </div>
    @if(auth()->user()->isPemilik())
        <a href="{{ route('pemasukan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Transaksi
        </a>
    @endif
</div>

{{-- Filter --}}
<div class="filter-bar mb-4">
    <form method="GET" action="{{ route('pemasukan.index') }}">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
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
                <select name="kategori_filter" class="form-select">
                    <option value="">Semua Kategori</option>
                    <option value="penjualan_lokal"  {{ request('kategori_filter') === 'penjualan_lokal'  ? 'selected' : '' }}>Penjualan Lokal</option>
                    <option value="penjualan_daerah" {{ request('kategori_filter') === 'penjualan_daerah' ? 'selected' : '' }}>Penjualan Daerah</option>
                    <option value="hibah"            {{ request('kategori_filter') === 'hibah'            ? 'selected' : '' }}>Hibah</option>
                    <option value="tambah_modal"     {{ request('kategori_filter') === 'tambah_modal'     ? 'selected' : '' }}>Tambah Modal</option>
                </select>
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>
                @if(request()->hasAny(['tanggal_dari','tanggal_sampai','kategori_filter','status']))
                <a href="{{ route('pemasukan.index') }}" class="btn btn-light" title="Reset filter">
                    <i class="bi bi-x-lg"></i>
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- Status filter chips (quick nav) --}}
@if(auth()->user()->isBagianKeuangan())
<div class="d-flex gap-2 flex-wrap mb-3">
    <a href="{{ route('pemasukan.index') }}"
       class="badge {{ !request('status') ? 'bg-ink-muted' : 'badge-neutral-soft' }}"
       style="font-size:var(--text-xs);padding:0.4em 0.9em;text-decoration:none;">Semua</a>
    <a href="{{ route('pemasukan.index', ['status' => 'belum_diverifikasi']) }}"
       class="badge {{ request('status') === 'belum_diverifikasi' ? 'bg-ochre' : 'badge-ochre-soft' }}"
       style="font-size:var(--text-xs);padding:0.4em 0.9em;text-decoration:none;">Menunggu Verifikasi</a>
    <a href="{{ route('pemasukan.index', ['status' => 'terverifikasi']) }}"
       class="badge {{ request('status') === 'terverifikasi' ? 'bg-moss' : 'badge-moss-soft' }}"
       style="font-size:var(--text-xs);padding:0.4em 0.9em;text-decoration:none;">Terverifikasi</a>
    <a href="{{ route('pemasukan.index', ['status' => 'perlu_diperbaiki']) }}"
       class="badge {{ request('status') === 'perlu_diperbaiki' ? 'bg-brick' : 'badge-brick-soft' }}"
       style="font-size:var(--text-xs);padding:0.4em 0.9em;text-decoration:none;">Perlu Diperbaiki</a>
</div>
@endif

{{-- Table --}}
<div class="table-container">
    <div class="table-responsive">
        <table class="table mobile-cards">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Pelanggan / Sumber</th>
                    <th>Kuantitas / Ket</th>
                    <th>Daerah</th>
                    <th class="text-end">Nominal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($pemasukans as $p)
                <tr>
                    <td data-label="Tanggal">
                        <span class="fw-semibold">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</span>
                    </td>
                    <td data-label="Kategori">
                        @if($p->kategori === 'penjualan' && $p->jenis_penjualan === 'lokal')
                            <span class="badge bg-moss">Penjualan Lokal</span>
                        @elseif($p->kategori === 'penjualan' && $p->jenis_penjualan === 'daerah')
                            <span class="badge bg-ochre">Penjualan Daerah</span>
                        @elseif($p->kategori === 'hibah')
                            <span class="badge badge-moss-soft">Hibah</span>
                        @elseif($p->kategori === 'tambah_modal')
                            <span class="badge badge-neutral-soft">Tambah Modal</span>
                        @else
                            <span class="badge badge-neutral-soft">{{ ucfirst($p->kategori) }}</span>
                        @endif
                    </td>
                    <td data-label="Pelanggan / Sumber">
                        @if($p->kategori === 'penjualan')
                            <span class="fw-semibold">{{ $p->nama_pelanggan }}</span>
                        @else
                            {{ $p->sumber_dana }}
                        @endif
                    </td>
                    <td data-label="Kuantitas / Ket">
                        @if($p->kategori === 'penjualan')
                            <span class="nominal-display">{{ number_format($p->kuantitas_kg, 2, ',', '.') }}</span>
                            <span class="text-muted" style="font-size:var(--text-xs);">kg</span>
                        @else
                            <span class="text-muted" style="font-size:var(--text-xs);">{{ \Illuminate\Support\Str::limit($p->keterangan, 40) ?: '—' }}</span>
                        @endif
                    </td>
                    <td data-label="Daerah">
                        {{ $p->daerah_tujuan ?? '—' }}
                    </td>
                    <td data-label="Nominal" class="text-end">
                        <div class="amount-chip {{ $p->status === 'terverifikasi' ? 'text-moss' : '' }}">
                            <span class="nominal-prefix">Rp</span>{{ number_format($p->nominal, 0, ',', '.') }}
                        </div>
                    </td>
                    <td data-label="Status">
                        @if($p->status === 'terverifikasi')
                            <span class="badge badge-moss-soft"><i class="bi bi-check-circle-fill"></i> Terverifikasi</span>
                        @elseif($p->status === 'perlu_diperbaiki')
                            <div>
                                <span class="badge badge-brick-soft"><i class="bi bi-exclamation-triangle-fill"></i> Perlu Diperbaiki</span>
                                @if($p->catatan_penolakan)
                                <div class="text-brick mt-1" style="font-size:var(--text-2xs);">
                                    <i class="bi bi-chat-left-text me-1"></i>{{ $p->catatan_penolakan }}
                                </div>
                                @endif
                            </div>
                        @else
                            <span class="badge badge-ochre-soft"><i class="bi bi-clock"></i> Menunggu</span>
                        @endif
                    </td>
                    <td data-label="Aksi" class="text-end">
                        <div class="d-inline-flex gap-1">
                            @if(auth()->user()->isBagianKeuangan() && $p->status === 'belum_diverifikasi')
                                <form method="POST" action="{{ route('pemasukan.verifikasi', $p) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success btn-icon" title="Verifikasi">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <button class="btn btn-sm btn-danger btn-icon" title="Tolak"
                                        data-bs-toggle="modal" data-bs-target="#tolakModal{{ $p->id }}">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                                {{-- Tolak Modal --}}
                                <div class="modal fade" id="tolakModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="POST" action="{{ route('pemasukan.tolak', $p) }}" class="modal-content">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tolak Transaksi</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <div class="text-muted" style="font-size:var(--text-xs);margin-bottom:0.75rem;">
                                                        Pemasukan
                                                        <strong>{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</strong>
                                                        — <strong>Rp {{ number_format($p->nominal, 0, ',', '.') }}</strong>
                                                    </div>
                                                    <label class="form-label">Catatan Penolakan <span class="text-brick">*</span></label>
                                                    <textarea name="catatan_penolakan" class="form-control" rows="3"
                                                              required placeholder="Jelaskan alasan penolakan..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="bi bi-send"></i> Kirim Penolakan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                            @if(auth()->user()->isPemilik() && $p->status === 'perlu_diperbaiki' && $p->id_user === auth()->id())
                                <a href="{{ route('pemasukan.edit', $p) }}"
                                   class="btn btn-sm btn-warning btn-icon" title="Perbaiki">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-inbox empty-state-icon"></i>
                            <div class="empty-state-title">Tidak ada data pemasukan</div>
                            <p class="empty-state-desc">
                                @if(request()->hasAny(['tanggal_dari','tanggal_sampai','kategori_filter','status']))
                                    Tidak ada transaksi yang cocok dengan filter. <a href="{{ route('pemasukan.index') }}">Reset filter</a>
                                @else
                                    Belum ada transaksi pemasukan yang tercatat.
                                @endif
                            </p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($pemasukans->hasPages())
    <div class="card-footer">
        {{ $pemasukans->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection
