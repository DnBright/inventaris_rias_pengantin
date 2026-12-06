@extends('layouts.app')

@section('title', 'Detail Penyewa — '.$penyewa->nama)
@section('page_title', $penyewa->nama)
@section('page_subtitle', 'Profil penyewa dan seluruh riwayat transaksi penyewaan')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Profil Penyewa</span>
                <a href="{{ route('penyewa.edit', $penyewa) }}" class="btn btn-outline-primary btn-sm">Edit</a>
            </div>
            <div class="card-body">
                <dl class="mb-3">
                    <dt class="small text-muted">Nama</dt>
                    <dd class="fw-semibold">{{ $penyewa->nama }}</dd>

                    <dt class="small text-muted">No. Telepon</dt>
                    <dd>{{ $penyewa->no_telepon }}</dd>

                    <dt class="small text-muted">Identitas</dt>
                    <dd>{{ $penyewa->identitas ?? '-' }}</dd>

                    <dt class="small text-muted">Alamat</dt>
                    <dd class="mb-0">{{ $penyewa->alamat ?? '-' }}</dd>
                </dl>

                <div class="d-grid gap-2">
                    @if($penyewa->whatsapp_number !== '')
                        <a href="https://wa.me/{{ $penyewa->whatsapp_number }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">
                            <i class="bi bi-whatsapp me-1"></i>Hubungi via WhatsApp
                        </a>
                    @endif
                    <a href="tel:{{ $penyewa->no_telepon }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-telephone me-1"></i>Telepon
                    </a>
                    @if(! $penyewa->transaksi()->exists())
                        <form action="{{ route('penyewa.destroy', $penyewa) }}" method="POST" onsubmit="return confirm('Hapus data penyewa ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Hapus Penyewa</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Riwayat Transaksi Penyewaan ({{ $penyewa->transaksi->count() }})</span>
                <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">+ Transaksi Baru</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Tgl Sewa</th>
                                <th>Jatuh Tempo</th>
                                <th>Barang</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penyewa->transaksi as $tx)
                                <tr>
                                    <td class="fw-semibold">
                                        <a href="{{ route('transaksi.show', $tx) }}" class="text-decoration-none">{{ $tx->no_transaksi }}</a>
                                    </td>
                                    <td>{{ $tx->tanggal_sewa->format('d/m/Y') }}</td>
                                    <td>{{ $tx->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                                    <td>
                                        {{ $tx->detailTransaksi->map(fn($d) => $d->barang->kode_barang)->implode(', ') }}
                                    </td>
                                    <td class="text-nowrap">Rp {{ number_format($tx->total_harga_sewa, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $tx->status_badge_class }}">
                                            {{ $tx->isOverdue() ? 'Terlambat ('.$tx->overdue_days.' hr)' : $tx->status_label }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('transaksi.show', $tx) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">Penyewa ini belum memiliki transaksi penyewaan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
