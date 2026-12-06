<div class="sidebar-brand d-none d-lg-block">
    <div class="d-flex align-items-center gap-2">
        <span class="rounded-3 p-2 d-inline-flex shadow-sm" style="background: rgba(255,255,255,0.22); border: 1px solid rgba(255,255,255,0.28);">
            <i class="bi bi-flower1 text-white fs-5"></i>
        </span>
        <div>
            <div class="fw-bold text-white lh-sm font-serif-bridal fs-5">Rias Pengantin</div>
            <small style="color: #fbcfe8;">Bridal Salon Inventory</small>
        </div>
    </div>
</div>

<nav class="pb-4">
    <div class="sidebar-nav-label">Utama</div>
    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('scan.index') }}" class="sidebar-link {{ request()->routeIs('scan.*') ? 'active' : '' }}">
        <i class="bi bi-qr-code-scan"></i><span>Scan QR Kamera</span>
    </a>

    <div class="sidebar-nav-label">Koleksi &amp; Inventaris</div>
    <a href="{{ route('barang.index') }}" class="sidebar-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
        <i class="bi bi-stars"></i><span>Katalog &amp; Data Barang</span>
    </a>
    <a href="{{ route('kategori.index') }}" class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
        <i class="bi bi-tags"></i><span>Kategori Barang</span>
    </a>
    <a href="{{ route('monitoring.index') }}" class="sidebar-link {{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
        <i class="bi bi-activity"></i><span>Monitoring Status</span>
        @if(($navOverdueCount ?? 0) > 0)
            <span class="badge bg-danger rounded-pill ms-auto">{{ $navOverdueCount }}</span>
        @endif
    </a>
    <a href="{{ route('riwayat.index') }}" class="sidebar-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i><span>Riwayat Barang</span>
    </a>

    <div class="sidebar-nav-label">Operasional Sewa</div>
    <a href="{{ route('penyewa.index') }}" class="sidebar-link {{ request()->routeIs('penyewa.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i><span>Data Penyewa</span>
    </a>
    <a href="{{ route('transaksi.index') }}" class="sidebar-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
        <i class="bi bi-receipt"></i><span>Transaksi Penyewaan</span>
    </a>
    <a href="{{ route('pengembalian.index') }}" class="sidebar-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
        <i class="bi bi-arrow-return-left"></i><span>Pengembalian Barang</span>
    </a>

    <div class="sidebar-nav-label">Pelaporan</div>
    <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph"></i><span>Laporan &amp; Ekspor</span>
    </a>
</nav>
