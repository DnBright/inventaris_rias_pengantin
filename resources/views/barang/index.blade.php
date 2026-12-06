@extends('layouts.app')

@section('title', 'Data Barang & QR Code')
@section('page_title', 'Data Barang & QR Code')
@section('page_subtitle', 'Daftar unit perlengkapan rias pengantin beserta identitas QR unik')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('barang.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small text-muted mb-1">Cari Kode / Nama / QR</label>
                <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Contoh: KB-001, Kebaya...">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Kategori</label>
                <select name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" @selected($kategoriId == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Barang::statusLabels() as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                <a href="{{ route('barang.create') }}" class="btn btn-success btn-sm ms-auto">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Barang
                </a>
            </div>
        </form>
    </div>
</div>

<form action="{{ route('barang.qr-print-batch') }}" method="GET" target="_blank">
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="small text-muted">Menampilkan {{ $barang->total() }} unit barang</span>
            <button type="submit" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-printer me-1"></i>Cetak Label QR (Terpilih / Semua)
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 36px;"><input type="checkbox" id="check-all-qr" class="form-check-input"></th>
                            <th>Kode & QR</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Harga Sewa</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barang as $item)
                            <tr>
                                <td><input type="checkbox" name="ids[]" value="{{ $item->id }}" class="form-check-input qr-check"></td>
                                <td>
                                    <div class="fw-bold text-primary">{{ $item->kode_barang }}</div>
                                    <small class="text-muted font-monospace">{{ $item->qr_code }}</small>
                                </td>
                                <td>
                                    <a href="{{ route('barang.show', $item) }}" class="fw-semibold text-decoration-none text-dark">
                                        {{ $item->nama_barang }}
                                    </a>
                                </td>
                                <td class="small">{{ $item->kategori->nama_kategori }}</td>
                                <td class="text-nowrap">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $item->kondisi_label }}</span></td>
                                <td><span class="badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('barang.show', $item) }}" class="btn btn-outline-primary btn-sm" title="Detail & QR">
                                        <i class="bi bi-qr-code"></i> Detail
                                    </a>
                                    <a href="{{ route('barang.edit', $item) }}" class="btn btn-outline-secondary btn-sm" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada barang ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($barang->hasPages())
            <div class="card-footer bg-white">{{ $barang->links() }}</div>
        @endif
    </div>
</form>

@push('scripts')
<script>
document.getElementById('check-all-qr')?.addEventListener('change', function() {
    document.querySelectorAll('.qr-check').forEach((cb) => cb.checked = this.checked);
});
</script>
@endpush
@endsection
