@extends('layouts.app')

@section('title', 'Transaksi Penyewaan')
@section('page_title', 'Transaksi Penyewaan')
@section('page_subtitle', 'Daftar seluruh transaksi penyewaan satuan (riwayat tetap tersimpan)')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('transaksi.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small text-muted mb-1">Cari No. Transaksi / Penyewa</label>
                <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="TRX-... atau nama penyewa">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Status Transaksi</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected($status === 'aktif')>Aktif Disewa</option>
                    <option value="sebagian_kembali" @selected($status === 'sebagian_kembali')>Sebagian Kembali</option>
                    <option value="terlambat" @selected($status === 'terlambat')>Terlambat / Jatuh Tempo</option>
                    <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                <a href="{{ route('transaksi.create') }}" class="btn btn-success btn-sm ms-auto">
                    <i class="bi bi-plus-lg me-1"></i>Transaksi Baru
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Penyewa</th>
                        <th>Tgl Sewa</th>
                        <th>Jatuh Tempo</th>
                        <th>Item (Kembali / Total)</th>
                        <th>Total Sewa</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $tx)
                        @php
                            $totalItems = $tx->detailTransaksi->count();
                            $returnedItems = $tx->detailTransaksi->filter(fn($d) => $d->detailPengembalian !== null)->count();
                        @endphp
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('transaksi.show', $tx) }}" class="text-decoration-none">{{ $tx->no_transaksi }}</a>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $tx->penyewa->nama }}</div>
                                <small class="text-muted">{{ $tx->penyewa->no_telepon }}</small>
                            </td>
                            <td>{{ $tx->tanggal_sewa->format('d/m/Y') }}</td>
                            <td>{{ $tx->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $returnedItems }} / {{ $totalItems }} kembali</span>
                            </td>
                            <td class="text-nowrap">Rp {{ number_format($tx->total_harga_sewa, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $tx->status_badge_class }}">
                                    {{ $tx->isOverdue() ? 'Terlambat ('.$tx->overdue_days.' hr)' : $tx->status_label }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                @if($tx->isActive())
                                    <a href="{{ route('pengembalian.create', ['transaksi_id' => $tx->id]) }}" class="btn btn-primary btn-sm">
                                        Kembali
                                    </a>
                                @endif
                                <a href="{{ route('transaksi.show', $tx) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada transaksi penyewaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transaksi->hasPages())
        <div class="card-footer bg-white">{{ $transaksi->links() }}</div>
    @endif
</div>
@endsection
