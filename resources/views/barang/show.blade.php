@extends('layouts.app')

@section('title', 'Detail Barang — '.$barang->kode_barang)
@section('page_title', $barang->kode_barang.' — '.$barang->nama_barang)
@section('page_subtitle', 'Detail unit perlengkapan, foto produk, label QR Code, dan riwayat status')

@section('content')
<div class="row g-4">
    {{-- Kolom Kiri: Foto Produk, QR Code & Pemulihan --}}
    <div class="col-lg-4">
        <div class="card mb-4 overflow-hidden">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-image me-1 text-primary"></i>Foto Perlengkapan</span>
                <span class="badge rounded-pill {{ $barang->status_badge_class }}">{{ $barang->status_label }}</span>
            </div>
            <div class="card-body p-3 text-center" style="background: linear-gradient(135deg, #fdf2f8 0%, #f5f3ff 100%);">
                <img src="{{ $barang->foto_url }}" alt="{{ $barang->nama_barang }}" class="img-fluid rounded-3 shadow-sm bg-white" style="max-height: 240px; object-fit: cover;">
            </div>
        </div>

        <div class="card mb-4 text-center">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-qr-code me-1 text-primary"></i>QR Code Unik</span>
                <span class="small font-monospace text-muted">{{ $barang->kode_barang }}</span>
            </div>
            <div class="card-body">
                <div class="d-inline-block p-3 bg-white border rounded-3 mb-2" style="border-color: #fbcfe8 !important;" id="qr-svg-container">
                    {!! $qrSvg !!}
                </div>
                <div class="fw-bold font-monospace text-dark">{{ $barang->qr_code }}</div>
                <div class="text-muted small mb-3">Kode Unit: {{ $barang->kode_barang }}</div>

                <div class="d-grid gap-2">
                    <a href="{{ route('barang.qr-label', $barang) }}" target="_blank" class="btn btn-primary btn-sm rounded-pill">
                        <i class="bi bi-printer me-1"></i>Cetak Label / Tag QR
                    </a>
                    <a href="{{ route('barang.qr-download', $barang) }}" class="btn btn-outline-primary btn-sm rounded-pill">
                        <i class="bi bi-download me-1"></i>Unduh QR (SVG)
                    </a>
                </div>
            </div>
        </div>

        @if(in_array($barang->status, [\App\Models\Barang::STATUS_RUSAK, \App\Models\Barang::STATUS_HILANG], true))
            <div class="card border-warning mb-4">
                <div class="card-header bg-warning-subtle text-warning-emphasis">
                    <i class="bi bi-wrench-adjustable me-1"></i>Tindak Lanjut / Pemulihan Status
                </div>
                <div class="card-body">
                    <form action="{{ route('barang.resolve-status', $barang) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Catatan Perbaikan / Penemuan Barang <span class="text-danger">*</span></label>
                            <textarea name="keterangan" rows="2" class="form-control form-control-sm" placeholder="Contoh: Selesai diperbaiki pengrajin / barang sudah ditemukan lengkap" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill">
                            <i class="bi bi-check-circle me-1"></i>Pulihkan Status Menjadi Tersedia
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    {{-- Kolom Kanan: Detail, Penyewaan Aktif, Riwayat --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>Informasi Perlengkapan</span>
                <div class="d-flex gap-2">
                    @if($barang->isAvailableForRental())
                        <a href="{{ route('transaksi.create', ['barang_id' => $barang->id]) }}" class="btn btn-success btn-sm rounded-pill px-3">
                            <i class="bi bi-bag-plus me-1"></i>Sewakan Barang Ini
                        </a>
                    @endif
                    <a href="{{ route('barang.edit', $barang) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    @if(! $barang->detailTransaksi()->exists())
                        <form action="{{ route('barang.destroy', $barang) }}" method="POST" onsubmit="return confirm('Hapus barang ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Kode Barang</dt>
                    <dd class="col-sm-8 fw-bold text-primary">{{ $barang->kode_barang }}</dd>

                    <dt class="col-sm-4 text-muted">Nama Barang</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $barang->nama_barang }}</dd>

                    <dt class="col-sm-4 text-muted">Kategori</dt>
                    <dd class="col-sm-8">{{ $barang->kategori->nama_kategori }}</dd>

                    <dt class="col-sm-4 text-muted">Harga Sewa Satuan</dt>
                    <dd class="col-sm-8 fw-bold" style="color: #6b21a8;">Rp {{ number_format($barang->harga_sewa, 0, ',', '.') }}</dd>

                    <dt class="col-sm-4 text-muted">Kondisi Fisik</dt>
                    <dd class="col-sm-8"><span class="badge bg-light text-dark border">{{ $barang->kondisi_label }}</span></dd>

                    <dt class="col-sm-4 text-muted">Status Saat Ini</dt>
                    <dd class="col-sm-8"><span class="badge rounded-pill {{ $barang->status_badge_class }}">{{ $barang->status_label }}</span></dd>

                    <dt class="col-sm-4 text-muted">Catatan</dt>
                    <dd class="col-sm-8 mb-0">{{ $barang->catatan ?? '-' }}</dd>
                </dl>
            </div>
        </div>

        @if($barang->activeDetailTransaksi?->transaksi)
            @php($activeTx = $barang->activeDetailTransaksi->transaksi)
            <div class="alert {{ $activeTx->isOverdue() ? 'alert-danger' : 'alert-primary' }} d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 border-0 shadow-sm">
                <div>
                    <div class="fw-bold">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Sedang dalam Transaksi Aktif: {{ $activeTx->no_transaksi }}
                    </div>
                    <div class="small">
                        Penyewa: <strong>{{ $activeTx->penyewa->nama }}</strong> ({{ $activeTx->penyewa->no_telepon }})
                        • Jatuh Tempo: {{ $activeTx->tanggal_jatuh_tempo->format('d/m/Y') }}
                        @if($activeTx->isOverdue())
                            <span class="badge bg-danger ms-1">Terlambat {{ $activeTx->overdue_days }} hari</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('pengembalian.create', ['transaksi_id' => $activeTx->id]) }}" class="btn btn-primary btn-sm rounded-pill">Proses Pengembalian</a>
                    <a href="{{ route('transaksi.show', $activeTx) }}" class="btn btn-outline-dark btn-sm rounded-pill">Detail Transaksi</a>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history me-1 text-primary"></i>Riwayat Perubahan Status &amp; Penyewaan (Kronologis)
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Perubahan Status</th>
                                <th>Admin / Petugas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barang->riwayat as $log)
                                <tr>
                                    <td class="text-nowrap">{{ $log->tanggal->format('d/m/Y H:i') }}</td>
                                    <td class="text-nowrap">
                                        <span class="badge bg-light text-secondary border">{{ $log->status_sebelumnya_label }}</span>
                                        <i class="bi bi-arrow-right mx-1"></i>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $log->status_baru_label }}</span>
                                    </td>
                                    <td>{{ $log->user?->nama ?? 'Sistem Otomatis' }}</td>
                                    <td>{{ $log->keterangan }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada riwayat status.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
