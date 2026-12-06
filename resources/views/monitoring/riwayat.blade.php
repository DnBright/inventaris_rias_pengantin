@extends('layouts.app')

@section('title', 'Riwayat Barang')
@section('page_title', 'Riwayat Perubahan Status Barang')
@section('page_subtitle', 'Jejak kronologis penyewaan, pengembalian, keterlambatan, dan kondisi seluruh unit')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('riwayat.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Cari Barang / Keterangan</label>
                <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Kode barang, nama, keterangan">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Status Baru</label>
                <select name="status_baru" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Barang::statusLabels() as $key => $label)
                        <option value="{{ $key }}" @selected($statusBaru === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead>
                    <tr>
                        <th>Tanggal & Waktu</th>
                        <th>Barang</th>
                        <th>Status Sebelumnya</th>
                        <th>Status Baru</th>
                        <th>Admin / Petugas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $log)
                        <tr>
                            <td class="text-nowrap">{{ $log->tanggal->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('barang.show', $log->barang) }}" class="fw-bold text-decoration-none">
                                    {{ $log->barang->kode_barang }}
                                </a>
                                <div>{{ $log->barang->nama_barang }}</div>
                            </td>
                            <td><span class="badge bg-light text-secondary border">{{ $log->status_sebelumnya_label }}</span></td>
                            <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $log->status_baru_label }}</span></td>
                            <td>{{ $log->user?->nama ?? 'Sistem Otomatis' }}</td>
                            <td>{{ $log->keterangan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat perubahan status barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($riwayat->hasPages())
        <div class="card-footer bg-white">{{ $riwayat->links() }}</div>
    @endif
</div>
@endsection
