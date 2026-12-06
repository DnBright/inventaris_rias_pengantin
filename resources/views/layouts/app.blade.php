<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Bridal &amp; Beauty Salon Inventory</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-rose: #db2777;
            --brand-rose-dark: #be185d;
            --brand-plum: #6b21a8;
            --brand-plum-deep: #4c1d95;
            --brand-blush: #fdf2f8;
            --brand-blush-soft: #fff8fb;
            --brand-border: #f3e8ff;
            --brand-rose-border: #fbcfe8;
            --bs-primary: #db2777;
            --bs-primary-rgb: 219, 39, 119;
            --bs-link-color: #be185d;
            --bs-link-hover-color: #9d174d;
        }
        body {
            background: radial-gradient(circle at top right, #fdf2f8 0%, #fff9fc 45%, #f9f5ff 100%);
            color: #2d1b36;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .font-serif-bridal {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar-desktop {
            width: 272px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #4c1d95 0%, #6b21a8 48%, #9d174d 100%);
            color: #ffffff;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 24px rgba(107, 33, 168, 0.14);
        }
        .sidebar-brand {
            padding: 1.35rem 1.25rem 1.1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }
        .sidebar-nav-label {
            font-size: 0.69rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(252, 231, 243, 0.65);
            padding: 1rem 1.25rem 0.38rem;
            font-weight: 700;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.64rem 1.25rem;
            margin: 0.12rem 0.65rem;
            border-radius: 0.65rem;
            color: rgba(255, 255, 255, 0.88);
            text-decoration: none;
            font-size: 0.91rem;
            font-weight: 500;
            transition: all 0.16s ease;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.13);
            color: #ffffff;
        }
        .sidebar-link.active {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.24) 0%, rgba(251, 207, 232, 0.16) 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 3px 0 0 #f9a8d4;
        }
        .main-content {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--brand-rose-border);
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .card {
            background-color: #ffffff;
            border: 1px solid var(--brand-border);
            border-radius: 1rem;
            box-shadow: 0 8px 24px -10px rgba(107, 33, 168, 0.08);
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #fae8ff;
            padding: 0.95rem 1.25rem;
            font-weight: 600;
            color: #3b0764;
            border-top-left-radius: 1rem !important;
            border-top-right-radius: 1rem !important;
        }
        .stat-card {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px -10px rgba(219, 39, 119, 0.18);
        }
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .table th {
            font-size: 0.77rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6b21a8;
            background-color: #fdf4ff;
            border-bottom: 1px solid #f3e8ff;
            padding-top: 0.8rem;
            padding-bottom: 0.8rem;
        }
        .table td {
            border-color: #faf5ff;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--brand-rose) 0%, var(--brand-rose-dark) 100%);
            border-color: var(--brand-rose-dark);
            color: #ffffff;
        }
        .btn-primary:hover, .btn-primary:focus {
            background: linear-gradient(135deg, var(--brand-rose-dark) 0%, var(--brand-plum) 100%);
            border-color: var(--brand-plum);
            color: #ffffff;
        }
        .btn-outline-primary {
            color: var(--brand-rose-dark);
            border-color: #f472b6;
        }
        .btn-outline-primary:hover {
            background-color: var(--brand-rose);
            border-color: var(--brand-rose);
            color: #ffffff;
        }
        .text-primary {
            color: var(--brand-rose-dark) !important;
        }
        .bg-primary {
            background-color: var(--brand-rose) !important;
        }
        .bg-primary-subtle {
            background-color: #fce7f3 !important;
        }
        .border-primary-subtle {
            border-color: #fbcfe8 !important;
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--brand-rose) 0%, var(--brand-plum) 100%);
            color: #ffffff;
        }
        .form-control:focus, .form-select:focus {
            border-color: #f472b6;
            box-shadow: 0 0 0 0.2rem rgba(219, 39, 119, 0.16);
        }
        .page-link {
            color: var(--brand-rose-dark);
        }
        .page-item.active .page-link {
            background-color: var(--brand-rose);
            border-color: var(--brand-rose);
        }
        .offcanvas-sidebar {
            background: linear-gradient(180deg, #4c1d95 0%, #6b21a8 48%, #9d174d 100%);
            color: #ffffff;
            width: 272px !important;
        }
        .bridal-thumb {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 0.65rem;
            border: 1px solid #fbcfe8;
            background-color: #fdf2f8;
            flex-shrink: 0;
        }
        .catalog-card {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            overflow: hidden;
        }
        .catalog-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px -12px rgba(157, 23, 77, 0.2);
        }
        .catalog-img-wrap {
            height: 175px;
            background: linear-gradient(135deg, #fdf2f8 0%, #f5f3ff 100%);
            overflow: hidden;
            position: relative;
        }
        .catalog-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="app-wrapper">
    {{-- Desktop Sidebar --}}
    <aside class="sidebar-desktop d-none d-lg-block">
        @include('layouts.partials.sidebar-menu')
    </aside>

    {{-- Mobile Offcanvas Drawer --}}
    <div class="offcanvas offcanvas-start offcanvas-sidebar d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header border-bottom border-white border-opacity-10">
            <span class="fw-bold text-white font-serif-bridal fs-5" id="mobileSidebarLabel">
                <i class="bi bi-flower1 me-2 text-pink"></i>Rias Pengantin
            </span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body p-0">
            @include('layouts.partials.sidebar-menu')
        </div>
    </div>

    <div class="main-content">
        {{-- Topbar --}}
        <header class="topbar px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-primary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 mb-0 fw-bold" style="color: #3b0764;">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <small class="text-muted d-none d-sm-inline">@yield('page_subtitle')</small>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <a href="{{ route('scan.index') }}" class="btn btn-outline-primary btn-sm d-none d-sm-inline-flex align-items-center gap-1 rounded-pill px-3">
                    <i class="bi bi-qr-code-scan"></i>
                    <span>Scan QR</span>
                </a>

                {{-- Overdue Reminder Bell --}}
                @php
                    $overdueCount = $navOverdueCount ?? 0;
                    $overdueItems = $navOverdueReminders ?? collect();
                @endphp
                <div class="dropdown">
                    <button class="btn btn-light border position-relative btn-sm px-2 py-1 rounded-pill" style="border-color: #fbcfe8 !important; background: #fff8fb;" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pengingat Keterlambatan">
                        <i class="bi bi-bell{{ $overdueCount > 0 ? '-fill text-danger' : ' text-primary' }} fs-5"></i>
                        @if($overdueCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $overdueCount }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg p-0 border-0" style="width: 350px; max-width: 92vw; border-radius: 0.9rem; overflow: hidden;">
                        <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center" style="background: #fdf2f8;">
                            <span class="fw-semibold small text-dark">
                                <i class="bi bi-exclamation-triangle-fill text-danger me-1"></i>
                                Pengingat Terlambat ({{ $overdueCount }})
                            </span>
                            <a href="{{ route('monitoring.index', ['status' => 'jatuh_tempo']) }}" class="small text-decoration-none fw-semibold">Lihat Semua</a>
                        </div>
                        <div style="max-height: 320px; overflow-y: auto; background: #ffffff;">
                            @forelse($overdueItems as $rem)
                                <div class="p-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <div class="fw-semibold small text-dark">{{ $rem->penyewa->nama }}</div>
                                            <div class="text-muted" style="font-size: 0.78rem;">
                                                {{ $rem->no_transaksi }} • {{ $rem->penyewa->no_telepon }}
                                            </div>
                                        </div>
                                        <span class="badge bg-danger rounded-pill">{{ $rem->overdue_days }} hr</span>
                                    </div>
                                    <div class="mt-1 text-muted" style="font-size: 0.78rem;">
                                        Belum kembali:
                                        {{ $rem->detailTransaksi->map(fn($d) => $d->barang->kode_barang)->implode(', ') }}
                                    </div>
                                    <div class="mt-2 d-flex gap-1">
                                        <a href="{{ route('pengembalian.create', ['transaksi_id' => $rem->id]) }}" class="btn btn-primary btn-sm py-0 px-2" style="font-size: 0.76rem;">
                                            Proses Kembali
                                        </a>
                                        @if($rem->penyewa->whatsapp_number !== '')
                                            <a href="https://wa.me/{{ $rem->penyewa->whatsapp_number }}" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm py-0 px-2" style="font-size: 0.76rem;">
                                                <i class="bi bi-whatsapp"></i> WA
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="p-3 text-center text-muted small">
                                    <i class="bi bi-check-circle text-success fs-4 d-block mb-1"></i>
                                    Tidak ada penyewaan yang melewati jatuh tempo.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- User Dropdown --}}
                <div class="dropdown">
                    <button class="btn btn-light border btn-sm dropdown-toggle d-flex align-items-center gap-2 rounded-pill px-3" style="border-color: #f3e8ff !important; background: #ffffff;" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle text-primary"></i>
                        <span class="d-none d-md-inline fw-medium">{{ Auth::user()->nama }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold small">{{ Auth::user()->nama }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                Username: {{ Auth::user()->username }} ({{ strtoupper(Auth::user()->role) }})
                            </div>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar / Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="p-3 p-lg-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Terdapat kesalahan input:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-4 py-2 bg-white border-top text-muted small d-flex justify-content-between flex-wrap gap-2" style="border-color: #fbcfe8 !important;">
            <span><i class="bi bi-flower1 text-primary me-1"></i>Sistem Manajemen Inventaris &amp; Penyewaan Perlengkapan Rias Pengantin</span>
            <span>Bridal &amp; Beauty Salon • Internal Admin / Owner</span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
