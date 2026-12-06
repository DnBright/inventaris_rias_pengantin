<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Inventaris Rias Pengantin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #1d4ed8;
            --brand-primary-dark: #1e3a8a;
            --brand-sidebar: #0f295c;
            --brand-bg: #f4f6f9;
            --brand-border: #e2e8f0;
        }
        body {
            background-color: var(--brand-bg);
            color: #1e293b;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar-desktop {
            width: 265px;
            flex-shrink: 0;
            background: linear-gradient(180deg, var(--brand-sidebar) 0%, #163775 100%);
            color: #ffffff;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }
        .sidebar-nav-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.55);
            padding: 0.9rem 1.25rem 0.35rem;
            font-weight: 600;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.62rem 1.25rem;
            color: rgba(255, 255, 255, 0.84);
            text-decoration: none;
            font-size: 0.92rem;
            border-left: 3px solid transparent;
            transition: all 0.15s ease;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.09);
            color: #ffffff;
        }
        .sidebar-link.active {
            background-color: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            font-weight: 600;
            border-left-color: #93c5fd;
        }
        .main-content {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--brand-border);
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .card {
            border: 1px solid var(--brand-border);
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid var(--brand-border);
            padding: 0.9rem 1.15rem;
            font-weight: 600;
        }
        .stat-card {
            transition: transform 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 0.65rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .table th {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #475569;
            background-color: #f8fafc;
            border-bottom-width: 1px;
        }
        .btn-primary {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
        }
        .btn-primary:hover {
            background-color: var(--brand-primary-dark);
            border-color: var(--brand-primary-dark);
        }
        .offcanvas-sidebar {
            background: linear-gradient(180deg, var(--brand-sidebar) 0%, #163775 100%);
            color: #ffffff;
            width: 270px !important;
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
            <span class="fw-bold text-white" id="mobileSidebarLabel">
                <i class="bi bi-gem me-2"></i>Rias Pengantin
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
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 mb-0 fw-semibold text-dark">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <small class="text-muted d-none d-sm-inline">@yield('page_subtitle')</small>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <a href="{{ route('scan.index') }}" class="btn btn-outline-primary btn-sm d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-qr-code-scan"></i>
                    <span>Scan QR</span>
                </a>

                {{-- Overdue Reminder Bell --}}
                @php
                    $overdueCount = $navOverdueCount ?? 0;
                    $overdueItems = $navOverdueReminders ?? collect();
                @endphp
                <div class="dropdown">
                    <button class="btn btn-light border position-relative btn-sm px-2 py-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pengingat Keterlambatan">
                        <i class="bi bi-bell{{ $overdueCount > 0 ? '-fill text-danger' : ' text-secondary' }} fs-5"></i>
                        @if($overdueCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $overdueCount }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg p-0" style="width: 340px; max-width: 92vw;">
                        <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small text-dark">
                                <i class="bi bi-exclamation-triangle-fill text-danger me-1"></i>
                                Pengingat Terlambat ({{ $overdueCount }})
                            </span>
                            <a href="{{ route('monitoring.index', ['status' => 'jatuh_tempo']) }}" class="small text-decoration-none">Lihat Semua</a>
                        </div>
                        <div style="max-height: 320px; overflow-y: auto;">
                            @forelse($overdueItems as $rem)
                                <div class="p-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <div class="fw-semibold small text-dark">{{ $rem->penyewa->nama }}</div>
                                            <div class="text-muted" style="font-size: 0.78rem;">
                                                {{ $rem->no_transaksi }} • {{ $rem->penyewa->no_telepon }}
                                            </div>
                                        </div>
                                        <span class="badge bg-danger">{{ $rem->overdue_days }} hr</span>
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
                    <button class="btn btn-light border btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle text-primary"></i>
                        <span class="d-none d-md-inline">{{ Auth::user()->nama }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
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
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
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

        <footer class="px-4 py-2 bg-white border-top text-muted small d-flex justify-content-between flex-wrap gap-2">
            <span>Sistem Manajemen Inventaris & Penyewaan Perlengkapan Rias Pengantin</span>
            <span>Internal Admin / Owner</span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
