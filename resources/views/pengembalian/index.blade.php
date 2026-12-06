@extends('layouts.app')

@section('title', 'Pengembalian Barang')
@section('page_title', 'Pengembalian & Pemeriksaan Barang')
@section('page_subtitle', 'Riwayat pemeriksaan pengembalian penuh maupun bertahap')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('pengembalian.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari no. transaksi atau penyewa...">
            <button type="submit" class="btn btn-outline-primary btn-sm">Cari</button>
            @if($search !== '')
                <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>
        <a href="{{ route('pengembalian.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-arrow-return-left me-1"></i>Proses Pengembalian Baru
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal Pemeriksaan</th>
                        <th>No. Transaksi</th>
                        <th>Penyewa</th>
                        <th>Petugas</th>
                        <th>Barang & Kondisi Kembali</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalian as $ret)
                        <tr>
                            <td class="text-nowrap">{{ $ret->tanggal_pemeriksaan->format('d/m/Y H:i') }}</td>
                            <td class="fw-semibold">
                                <a href="{{ route('transaksi.show', $ret->transaksi) }}" class="text-decoration-none">
                                    {{ $ret->transaksi->no_transaksi }}
                                </a>
                            </td>
                            <td>{{ $ret->transaksi->penyewa->nama }}</td>
                            <td>{{ $ret->user->nama }}</td>
                            <td>
                                @foreach($ret->detailPengembalian as $dp)
                                    <span class="badge {{ $dp->kondisi_badge_class }} me-1 mb-1">
                                        {{ $dp->detailTransaksi->barang->kode_barang }}: {{ $dp->kondisi_label }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="text-end">
                                <a href="{{ route('pengembalian.show', $ret) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pengembalian barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengembalian->hasPages())
        <div class="card-footer bg-white">{{ $pengembalian->links() }}</div>
    @endif
</div>
@endsection
