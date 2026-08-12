@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Semua Notifikasi</h4>
    @if(auth()->user()->notifikasis()->where('is_read', false)->count() > 0)
        <form action="{{ route('notifikasi.bacaSemua') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-outline-primary btn-sm rounded-3"><i class="bi bi-check-all me-1"></i> Tandai Semua Dibaca</button>
        </form>
    @endif
</div>

<div class="card border-0 shadow-sm col-md-10">
    <div class="card-body p-0">
        <ul class="list-group list-group-flush rounded-4">
            @forelse($notifikasis as $notif)
                <li class="list-group-item p-3 d-flex justify-content-between align-items-center {{ !$notif->is_read ? 'bg-light bg-opacity-50' : '' }}">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-dark">{{ $notif->judul }}</span>
                            @if(!$notif->is_read)
                                <span class="badge bg-brick rounded-circle p-1" style="width: 8px; height: 8px;" title="Belum dibaca"><span class="visually-hidden">New</span></span>
                            @endif
                        </div>
                        <div class="text-muted mt-1" style="font-size: 0.9rem;">{{ $notif->pesan }}</div>
                        <div class="text-secondary small mt-2" style="font-size: 0.75rem;">
                            <i class="bi bi-clock me-1"></i> {{ $notif->created_at->format('d M Y, H:i') }} ({{ $notif->created_at->diffForHumans() }})
                        </div>
                    </div>
                    <div>
                        @if(!$notif->is_read)
                            <form action="{{ route('notifikasi.baca', $notif) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-light border shadow-sm text-nowrap">
                                    Buka & Tandai Dibaca <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </form>
                        @elseif($notif->link)
                            <a href="{{ $notif->link }}" class="btn btn-sm btn-light border text-nowrap">Buka Link</a>
                        @endif
                    </div>
                </li>
            @empty
                <li class="list-group-item p-5 text-center"><div class="d-flex flex-column align-items-center justify-content-center"><i class="bi bi-bell-slash fs-1 text-muted mb-2"></i><h6 class="fw-semibold text-dark mb-1">Belum ada notifikasi</h6><p class="text-muted small mb-0">Semua pemberitahuan akan muncul di sini.</p></div></li>
            @endforelse
        </ul>
    </div>
    @if($notifikasis->hasPages())
        <div class="card-footer bg-white border-top-0 pt-3 pb-3">
            {{ $notifikasis->links() }}
        </div>
    @endif
</div>
@endsection

