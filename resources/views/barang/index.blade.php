@extends('layouts.app')

@section('title', 'Katalog & Data Barang')
@section('page_title', 'Katalog & Data Perlengkapan')
@section('page_subtitle', 'Koleksi satuan perlengkapan rias pengantin beserta foto dan QR Code unik')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('barang.index') }}" method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="view" value="{{ $viewMode }}">
            <div class="col-md-4">
                <label class="form-label small text-muted mb-1">Cari Kode / Nama / QR</label>
                <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Contoh: KB-001, Mahkota...">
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
                <a href="{{ route('barang.index', ['view' => $viewMode]) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm ms-auto rounded-pill px-3">
                    <i class="bi bi-plus-lg me-1"></i>Tambah
                </a>
            </div>
        </form>
    </div>
</div>

<form action="{{ route('barang.qr-print-batch') }}" method="GET" target="_blank">
    <div class="card mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <span class="small text-muted fw-normal">Menampilkan <strong>{{ $barang->total() }}</strong> unit barang</span>
                <div class="form-check form-check-inline mb-0 small">
                    <input type="checkbox" id="check-all-qr" class="form-check-input">
                    <label for="check-all-qr" class="form-check-label text-muted">Pilih Semua Halaman Ini</label>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="btn-group btn-group-sm" role="group" aria-label="Mode tampilan">
                    <a href="{{ route('barang.index', array_merge(request()->query(), ['view' => 'galeri'])) }}"
                       class="btn {{ $viewMode === 'galeri' ? 'btn-primary' : 'btn-outline-primary' }}">
                        <i class="bi bi-grid-3x3-gap me-1"></i>Galeri
                    </a>
                    <a href="{{ route('barang.index', array_merge(request()->query(), ['view' => 'tabel'])) }}"
                       class="btn {{ $viewMode === 'tabel' ? 'btn-primary' : 'btn-outline-primary' }}">
                        <i class="bi bi-table me-1"></i>Tabel
                    </a>
                </div>
                <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-printer me-1"></i>Cetak Label QR
                </button>
            </div>
        </div>
    </div>

    @if($viewMode === 'galeri')
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 mb-3">
            @forelse($barang as $item)
                <div class="col">
                    <div class="card catalog-card h-100">
                        <div class="catalog-img-wrap">
                            <img src="{{ $item->foto_url }}" alt="{{ $item->nama_barang }}">
                            <div class="position-absolute top-0 start-0 p-2">
                                <input type="checkbox" name="ids[]" value="{{ $item->id }}" class="form-check-input qr-check shadow-sm" title="Pilih untuk cetak QR">
                            </div>
                            <div class="position-absolute top-0 end-0 p-2">
                                <span class="badge rounded-pill {{ $item->status_badge_class }} shadow-sm">{{ $item->status_label }}</span>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-primary small">{{ $item->kode_barang }}</span>
                                <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;">{{ $item->kondisi_label }}</span>
                            </div>
                            <a href="{{ route('barang.show', $item) }}" class="fw-semibold text-dark text-decoration-none mb-1" style="line-height: 1.35;">
                                {{ $item->nama_barang }}
                            </a>
                            <div class="small text-muted mb-2">{{ $item->kategori->nama_kategori }}</div>
                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center" style="border-color: #faf5ff !important;">
                                <span class="fw-bold" style="color: #6b21a8;">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</span>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('barang.show', $item) }}" class="btn btn-outline-primary btn-sm py-0 px-2" title="Detail & QR">
                                        <i class="bi bi-qr-code"></i> Detail
                                    </a>
                                    <a href="{{ route('barang.edit', $item) }}" class="btn btn-outline-secondary btn-sm py-0 px-2" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card p-4 text-center text-muted">Tidak ada barang ditemukan.</div>
                </div>
            @endforelse
        </div>
    @else
        <div class="card mb-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 36px;"></th>
                                <th>Foto &amp; Nama Barang</th>
                                <th>Kode &amp; QR</th>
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
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $item->foto_url }}" alt="{{ $item->nama_barang }}" class="bridal-thumb">
                                            <a href="{{ route('barang.show', $item) }}" class="fw-semibold text-decoration-none text-dark">
                                                {{ $item->nama_barang }}
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $item->kode_barang }}</div>
                                        <small class="text-muted font-monospace">{{ $item->qr_code }}</small>
                                    </td>
                                    <td class="small">{{ $item->kategori->nama_kategori }}</td>
                                    <td class="text-nowrap">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $item->kondisi_label }}</span></td>
                                    <td><span class="badge rounded-pill {{ $item->status_badge_class }}">{{ $item->status_label }}</span></td>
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
        </div>
    @endif

    @if($barang->hasPages())
        <div class="card card-body py-2 px-3 bg-white">{{ $barang->links() }}</div>
    @endif
</form>

@push('scripts')
<script>
document.getElementById('check-all-qr')?.addEventListener('change', function() {
    document.querySelectorAll('.qr-check').forEach((cb) => cb.checked = this.checked);
});
</script>
@endpush
@endsection
