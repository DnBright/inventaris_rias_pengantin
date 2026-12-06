@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan inventaris, pengingat keterlambatan, dan aktivitas penyewaan')

@section('content')
{{-- Kartu Ringkasan Status Barang --}}
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label' => 'Total Barang', 'value' => $summary['total'], 'icon' => 'bi-box-seam', 'bg' => 'bg-primary bg-opacity-10 text-primary', 'url' => route('barang.index')],
            ['label' => 'Tersedia', 'value' => $summary['tersedia'], 'icon' => 'bi-check-circle', 'bg' => 'bg-success bg-opacity-10 text-success', 'url' => route('monitoring.index', ['status' => 'tersedia'])],
            ['label' => 'Disewa', 'value' => $summary['disewa'], 'icon' => 'bi-bag-check', 'bg' => 'bg-info bg-opacity-10 text-primary', 'url' => route('monitoring.index', ['status' => 'disewa'])],
            ['label' => 'Terlambat', 'value' => $summary['terlambat'], 'icon' => 'bi-exclamation-triangle', 'bg' => 'bg-danger bg-opacity-10 text-danger', 'url' => route('monitoring.index', ['status' => 'terlambat'])],
            ['label' => 'Rusak', 'value' => $summary['rusak'], 'icon' => 'bi-tools', 'bg' => 'bg-warning bg-opacity-10 text-warning-emphasis', 'url' => route('monitoring.index', ['status' => 'rusak'])],
            ['label' => 'Hilang', 'value' => $summary['hilang'], 'icon' => 'bi-question-octagon', 'bg' => 'bg-dark bg-opacity-10 text-dark', 'url' => route('monitoring.index', ['status' => 'hilang'])],
        ];
    @endphp

    @foreach($cards as $card)
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ $card['url'] }}" class="text-decoration-none">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between p-3">
                        <div>
                            <div class="text-muted small">{{ $card['label'] }}</div>
                            <div class="fs-3 fw-bold text-dark">{{ $card['value'] }}</div>
                        </div>
                        <span class="stat-icon {{ $card['bg'] }}">
                            <i class="bi {{ $card['icon'] }}"></i>
                        </span>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

{{-- Panel Pengingat Pengembalian Terlambat / Jatuh Tempo --}}
@if($overdueReminders->isNotEmpty())
<div class="card border-danger mb-4 shadow-sm">
    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <i class="bi bi-bell-fill me-2"></i>
            <strong>Pengingat Pengembalian Terlambat / Melewati Jatuh Tempo ({{ $overdueReminders->count() }} Transaksi)</strong>
        </div>
        <a href="{{ route('monitoring.index', ['status' => 'jatuh_tempo']) }}" class="btn btn-light btn-sm text-danger fw-semibold">
            Buka Monitoring Jatuh Tempo
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Penyewa & Kontak</th>
                        <th>Jatuh Tempo</th>
                        <th>Terlambat</th>
                        <th>Barang Belum Kembali</th>
                        <th class="text-end">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($overdueReminders as $rem)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('transaksi.show', $rem) }}" class="text-decoration-none">
                                    {{ $rem->no_transaksi }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $rem->penyewa->nama }}</div>
                                <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $rem->penyewa->no_telepon }}</small>
                            </td>
                            <td>{{ $rem->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                            <td><span class="badge bg-danger">{{ $rem->overdue_days }} hari</span></td>
                            <td>
                                <ul class="list-unstyled mb-0 small">
                                    @foreach($rem->detailTransaksi as $dt)
                                        <li>
                                            <span class="badge bg-light text-dark border">{{ $dt->barang->kode_barang }}</span>
                                            {{ $dt->barang->nama_barang }}
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 flex-wrap justify-content-end">
                                    <a href="{{ route('pengembalian.create', ['transaksi_id' => $rem->id]) }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-arrow-return-left me-1"></i>Proses Kembali
                                    </a>
                                    @if($rem->penyewa->whatsapp_number !== '')
                                        <a href="https://wa.me/{{ $rem->penyewa->whatsapp_number }}?text={{ urlencode('Halo '.$rem->penyewa->nama.', kami mengingatkan pengembalian perlengkapan rias transaksi '.$rem->no_transaksi.' yang jatuh tempo pada '.$rem->tanggal_jatuh_tempo->format('d/m/Y').'. Terima kasih.') }}"
                                           target="_blank" rel="noopener" class="btn btn-outline-success btn-sm" title="Hubungi via WhatsApp">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
                                    @endif
                                    <a href="tel:{{ $rem->penyewa->no_telepon }}" class="btn btn-outline-secondary btn-sm" title="Telepon Penyewa">
                                        <i class="bi bi-telephone"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@else
<div class="alert alert-primary bg-primary bg-opacity-10 border-primary border-opacity-25 text-primary d-flex align-items-center justify-content-between mb-4">
    <div>
        <i class="bi bi-check-circle-fill me-2"></i>
        <strong>Tidak ada penyewaan terlambat.</strong> Seluruh pengembalian berada dalam batas tanggal jatuh tempo.
    </div>
    <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Buat Penyewaan
    </a>
</div>
@endif

<div class="row g-4">
    {{-- Transaksi Terbaru --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt me-2 text-primary"></i>Transaksi Terbaru</span>
                <div class="d-flex gap-2">
                    <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">+ Sewa Baru</a>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm">Semua</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Penyewa</th>
                                <th>Jatuh Tempo</th>
                                <th>Item</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiTerbaru as $tx)
                                <tr>
                                    <td class="fw-semibold">
                                        <a href="{{ route('transaksi.show', $tx) }}" class="text-decoration-none">{{ $tx->no_transaksi }}</a>
                                    </td>
                                    <td>{{ $tx->penyewa->nama }}</td>
                                    <td>{{ $tx->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                                    <td>{{ $tx->detailTransaksi->count() }} unit</td>
                                    <td>
                                        <span class="badge {{ $tx->status_badge_class }}">
                                            {{ $tx->isOverdue() ? 'Terlambat ('.$tx->overdue_days.' hr)' : $tx->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi penyewaan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Barang Perlu Diperiksa --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-search me-2 text-warning"></i>Barang Perlu Diperiksa</span>
                <a href="{{ route('monitoring.index') }}" class="btn btn-outline-secondary btn-sm">Monitoring</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($barangPerluDiperiksa as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <a href="{{ route('barang.show', $item) }}" class="fw-semibold text-decoration-none">
                                    {{ $item->kode_barang }} — {{ $item->nama_barang }}
                                </a>
                                <div class="text-muted small">
                                    {{ $item->kategori->nama_kategori }}
                                    @if($item->activeDetailTransaksi?->transaksi)
                                        • Penyewa: {{ $item->activeDetailTransaksi->transaksi->penyewa->nama }}
                                    @endif
                                </div>
                            </div>
                            <span class="badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">
                            Semua barang dalam kondisi baik dan terkendali.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    {{-- Aktivitas Admin / Riwayat Terbaru --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Aktivitas & Riwayat Status Barang Terbaru</span>
                <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary btn-sm">Lihat Semua Riwayat</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Barang</th>
                                <th>Perubahan Status</th>
                                <th>Petugas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aktivitasTerbaru as $log)
                                <tr>
                                    <td class="text-nowrap">{{ $log->tanggal->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('barang.show', $log->barang) }}" class="text-decoration-none fw-semibold">
                                            {{ $log->barang->kode_barang }}
                                        </a>
                                        <span class="text-muted">— {{ $log->barang->nama_barang }}</span>
                                    </td>
                                    <td class="text-nowrap">
                                        <span class="badge bg-light text-secondary border">{{ $log->status_sebelumnya_label }}</span>
                                        <i class="bi bi-arrow-right mx-1 text-muted"></i>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $log->status_baru_label }}</span>
                                    </td>
                                    <td>{{ $log->user?->nama ?? 'Sistem Otomatis' }}</td>
                                    <td>{{ $log->keterangan }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat aktivitas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
