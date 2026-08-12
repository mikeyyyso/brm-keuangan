@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Catat Pinjaman Kasbon Baru</h4>
</div>

<div class="card border-0 shadow-sm col-md-8">
    <form method="POST" action="{{ route('kasbon.store') }}" class="card-body p-4">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Karyawan</label>
            <select name="id_karyawan" class="form-select" required>
                <option value="">-- pilih karyawan --</option>
                @foreach($karyawans as $k)
                    <option value="{{ $k->id }}">
                        {{ $k->nama }} ({{ ucfirst($k->jenis) }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal Pinjam</label>
            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nominal Pinjaman (Rp)</label>
            <input type="number" name="nominal" class="form-control" required placeholder="mis. 50000" min="1">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Keterangan / Alasan Pinjam</label>
            <input type="text" name="keterangan" class="form-control" placeholder="mis. pinjam untuk servis motor">
        </div>

        <div class="mt-4">
            <button class="btn btn-primary shadow-sm px-4"><i class="bi bi-save me-1"></i> Simpan Catatan Kasbon</button>
            <a href="{{ route('kasbon.index') }}" class="btn btn-light ms-2">Batal</a>
        </div>
    </form>
</div>
@endsection
