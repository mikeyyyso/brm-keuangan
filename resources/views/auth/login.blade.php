@extends('layouts.app')
@section('title', 'Login - SI Keuangan BRM')
@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-5 col-lg-4">
        <div class="text-center mb-2">
            <div class="d-inline-flex align-items-center justify-content-center bg-ochre text-white rounded-circle mb-3 shadow-sm" style="width: 64px; height: 64px;">
                <i class="bi bi-wallet2 fs-2"></i>
            </div>
            <h3 class="fw-bold mb-1">SI Keuangan</h3>
            <p class="text-muted">Berkah Rahayu Mandiri</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger shadow-sm rounded-4 py-2 px-3 mb-4 border-0">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                    <span class="small fw-medium">{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Username</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" name="username" class="form-control bg-light border-0 fs-6" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Password</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control bg-light border-0 fs-6" placeholder="Masukkan password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm fw-bold rounded-3 fs-6">
                        Masuk Sistem <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
        <div class="text-center mt-4">
            <small class="text-muted">&copy; {{ date('Y') }} Berkah Rahayu Mandiri</small>
        </div>
    </div>
</div>
@endsection

