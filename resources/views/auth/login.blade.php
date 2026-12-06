@extends('layouts.guest')

@section('title', 'Login Admin / Owner')

@section('content')
<div class="card border-0 shadow-lg" style="max-width: 430px; width: 100%; border-radius: 1rem;">
    <div class="card-body p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary mb-3" style="width: 64px; height: 64px;">
                <i class="bi bi-gem fs-2"></i>
            </div>
            <h1 class="h4 fw-bold text-dark mb-1">Inventaris Rias Pengantin</h1>
            <p class="text-muted small mb-0">Masuk sebagai Admin atau Owner untuk mengelola perlengkapan & penyewaan.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success small py-2">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger small py-2">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold small">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror"
                           placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password" required>
                </div>
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label small text-muted" for="remember">Ingat sesi login saya</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
            </button>
        </form>
    </div>
</div>
@endsection
