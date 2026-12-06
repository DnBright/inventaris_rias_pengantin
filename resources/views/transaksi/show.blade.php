@extends('layouts.app')

@section('title', 'Detail Transaksi — '.$transaksi->no_transaksi)
@section('page_title', 'Transaksi '.$transaksi->no_transaksi)
@section('page_subtitle', 'Rincian penyewaan, status tiap unit barang, dan riwayat pengembalian')

@section('content')
@if($transaksi->isOverdue())
    <div class="alert alert-danger d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Transaksi Melewati Jatuh Tempo ({{ $transaksi->overdue_days }} hari)!</strong>
            Jatuh tempo pada {{ $transaksi->tanggal_jatuh_tempo->format('d/m/Y') }}.
        </div>
        <div class="d-flex gap-2">
            @if($transaksi->penyewa->whatsapp_number !== '')
                <a href="https://wa.me/{{ $transaksi->penyewa->whatsapp_number }}" target="_blank" rel="noopener" class="btn btn-light btn-sm text-success fw-semibold">
                    <i class="bi bi-whatsapp me-1"></i>Hubungi Penyewa
                </a>
            @endif
            <a href="{{ route('pengembalian.create', ['transaksi_id' => $transaksi->id]) }}" class="btn btn-dark btn-sm">
                <i class="bi bi-arrow-return-left me-1"></i>Proses Pengembalian Sekarang
            </a>
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Ringkasan Transaksi</span>
                <span class="badge {{ $transaksi->status_badge_class }}">
                    {{ $transaksi->isOverdue() ? 'Terlambat' : $transaksi->status_label }}
                </span>
            </div>
            <div class="card-body">
                <dl class="row small mb-3">
                    <dt class="col-5 text-muted">No. Transaksi</dt>
                    <dd class="col-7 fw-bold">{{ $transaksi->no_transaksi }}</dd>

                    <dt class="col-5 text-muted">Penyewa</dt>
                    <dd class="col-7">
                        <a href="{{ route('penyewa.show', $transaksi->penyewa) }}" class="fw-semibold text-decoration-none">
                            {{ $transaksi->penyewa->nama }}
                        </a><br>
                        <span class="text-muted">{{ $transaksi->penyewa->no_telepon }}</span>
                    </dd>

                    <dt class="col-5 text-muted">Tanggal Sewa</dt>
                    <dd class="col-7">{{ $transaksi->tanggal_sewa->format('d/m/Y') }}</dd>

                    <dt class="col-5 text-muted">Jatuh Tempo</dt>
                    <dd class="col-7 fw-semibold">{{ $transaksi->tanggal_jatuh_tempo->format('d/m/Y') }}</dd>

                    <dt class="col-5 text-muted">Admin Input</dt>
                    <dd class="col-7">{{ $transaksi->user->nama }}</dd>

                    <dt class="col-5 text-muted">Total Sewa</dt>
                    <dd class="col-7 fw-bold text-primary">Rp {{ number_format($transaksi->total_harga_sewa, 0, ',', '.') }}</dd>

                    <dt class="col-5 text-muted">Catatan</dt>
                    <dd class="col-7 mb-0">{{ $transaksi->catatan ?? '-' }}</dd>
                </dl>

                @if($transaksi->isActive())
                    <a href="{{ route('pengembalian.create', ['transaksi_id' => $transaksi->id]) }}" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-return-left me-1"></i>Proses Pengembalian Barang
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">Daftar Perlengkapan yang Disewa</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>Kode & Nama Barang</th>
                                <th>Harga Sewa</th>
                                <th>Status Barang</th>
                                <th>Pemeriksaan Kembali</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->detailTransaksi as $detail)
                                <tr>
                                    <td>
                                        <a href="{{ route('barang.show', $detail->barang) }}" class="fw-bold text-decoration-none">
                                            {{ $detail->barang->kode_barang }}
                                        </a>
                                        <div>{{ $detail->barang->nama_barang }}</div>
                                        <small class="text-muted">{{ $detail->barang->kategori->nama_kategori }}</small>
                                    </td>
                                    <td class="text-nowrap">Rp {{ number_format($detail->harga_sewa, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $detail->barang->status_badge_class }}">
                                            {{ $detail->barang->status_label }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($detail->detailPengembalian)
                                            <span class="badge {{ $detail->detailPengembalian->kondisi_badge_class }}">
                                                {{ $detail->detailPengembalian->kondisi_label }}
                                            </span>
                                            <div class="text-muted mt-1" style="font-size: 0.76rem;">
                                                Tgl: {{ $detail->detailPengembalian->pengembalian->tanggal_pemeriksaan->format('d/m/Y H:i') }}
                                                @if($detail->detailPengembalian->catatan)
                                                    <br>Catatan: {{ $detail->detailPengembalian->catatan }}
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-danger fw-semibold">Belum Dikembalikan</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Sesi Pengembalian / Pemeriksaan ({{ $transaksi->pengembalian->count() }})</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>Tgl Pemeriksaan</th>
                                <th>Petugas</th>
                                <th>Barang Diproses</th>
                                <th>Keterangan</th>
                                <th class="text-end">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi->pengembalian as $ret)
                                <tr>
                                    <td class="text-nowrap">{{ $ret->tanggal_pemeriksaan->format('d/m/Y H:i') }}</td>
                                    <td>{{ $ret->user->nama }}</td>
                                    <td>
                                        @foreach($ret->detailPengembalian as $dp)
                                            <span class="badge bg-light text-dark border">
                                                {{ $dp->detailTransaksi->barang->kode_barang }} ({{ $dp->kondisi_label }})
                                            </span>
                                        @endforeach
                                    </td>
                                    <td>{{ $ret->keterangan ?? '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('pengembalian.show', $ret) }}" class="btn btn-outline-primary btn-sm">Lihat</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada sesi pengembalian yang tercatat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
