@extends('layouts.guest')

@section('title', 'Login Admin / Owner')

@section('content')
<div class="login-shell row g-0">
    {{-- Sisi Kiri: Editorial Bridal & Beauty Salon --}}
    <div class="col-lg-6 login-editorial p-4 p-lg-5 d-flex flex-column justify-content-between">
        <div>
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4" style="background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.25);">
                <i class="bi bi-flower1"></i>
                <span class="small fw-semibold">Bridal &amp; Beauty Salon Atelier</span>
            </div>
            <h1 class="font-serif-bridal display-6 fw-bold mb-3">
                Sistem Inventaris &amp; Penyewaan Rias Pengantin
            </h1>
            <p class="mb-4 opacity-90" style="line-height: 1.65;">
                Kelola koleksi kebaya, mahkota, perhiasan, dan perlengkapan rias pengantin satuan secara presisi dengan label QR Code dan pemantauan jatuh tempo otomatis.
            </p>
        </div>

        <div class="my-3 text-center d-none d-md-block">
            <svg viewBox="0 0 360 150" class="w-100" style="max-width: 310px;" aria-hidden="true">
                <rect x="10" y="10" width="340" height="130" rx="18" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.28)" stroke-width="1.5"/>
                <path d="M120 96 L134 52 L162 76 L180 38 L198 76 L226 52 L240 96 Z" fill="#fde68a" stroke="#ffffff" stroke-width="2" stroke-linejoin="round"/>
                <rect x="120" y="96" width="120" height="14" rx="5" fill="#f59e0b" stroke="#ffffff" stroke-width="1.5"/>
                <circle cx="180" cy="34" r="5" fill="#fbcfe8"/>
                <circle cx="134" cy="48" r="4" fill="#fbcfe8"/>
                <circle cx="226" cy="48" r="4" fill="#fbcfe8"/>
                <text x="180" y="128" text-anchor="middle" fill="#fce7f3" font-size="11" font-family="Plus Jakarta Sans, sans-serif" font-weight="600">KOLEKSI SATUAN • QR TRACKING • REMINDER</text>
            </svg>
        </div>

        <div class="d-flex flex-wrap gap-2 small">
            <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,0.16);"><i class="bi bi-qr-code-scan me-1"></i>Scan Kamera HP</span>
            <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,0.16);"><i class="bi bi-bell me-1"></i>Deteksi Terlambat</span>
            <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,0.16);"><i class="bi bi-shield-check me-1"></i>Khusus Admin / Owner</span>
        </div>
    </div>

    {{-- Sisi Kanan: Form Login --}}
    <div class="col-lg-6 p-4 p-lg-5 d-flex flex-column justify-content-center bg-white">
        <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 52px; height: 52px; background: #fdf2f8; color: #db2777; border: 1px solid #fbcfe8;">
                <i class="bi bi-gem fs-4"></i>
            </div>
            <h2 class="h4 fw-bold mb-1" style="color: #3b0764;">Masuk ke Panel Manajemen</h2>
            <p class="text-muted small mb-0">Gunakan akun Admin atau Owner internal untuk melanjutkan.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success small py-2 border-0">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger small py-2 border-0">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold small" style="color: #4c1d95;">Username</label>
                <div class="input-group">
                    <span class="input-group-text" style="background: #fdf2f8; border-color: #fbcfe8; color: #be185d;"><i class="bi bi-person"></i></span>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror"
                           placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small" style="color: #4c1d95;">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background: #fdf2f8; border-color: #fbcfe8; color: #be185d;"><i class="bi bi-lock"></i></span>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password" required>
                    <button type="button" class="btn btn-outline-secondary" id="toggle-password-btn" style="border-color: #dee2e6;" title="Tampilkan/Sembunyikan Password">
                        <i class="bi bi-eye" id="toggle-password-icon"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label small text-muted" for="remember">Ingat sesi login saya</label>
            </div>

            <button type="submit" class="btn btn-bridal w-100 py-2 fw-semibold shadow-sm">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
            </button>
        </form>
    </div>
</div>

<script>
document.getElementById('toggle-password-btn')?.addEventListener('click', function() {
    const input = document.getElementById('password');
    const icon = document.getElementById('toggle-password-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
});
</script>
@endsection
