@extends('layouts.app')

@section('title', 'Monitoring Status Barang')
@section('page_title', 'Monitoring Status Perlengkapan')
@section('page_subtitle', 'Pantau ketersediaan, pemakaian, keterlambatan jatuh tempo, kerusakan, dan kehilangan')

@section('content')
{{-- Tab Filter Status --}}
<ul class="nav nav-pills flex-wrap gap-1 mb-3">
    @php
        $tabs = [
            'semua' => ['label' => 'Semua', 'count' => $counts['semua'], 'badge' => 'bg-secondary'],
            'tersedia' => ['label' => 'Tersedia', 'count' => $counts['tersedia'], 'badge' => 'bg-success'],
            'disewa' => ['label' => 'Disewa', 'count' => $counts['disewa'], 'badge' => 'bg-primary'],
            'terlambat' => ['label' => 'Terlambat', 'count' => $counts['terlambat'], 'badge' => 'bg-danger'],
            'jatuh_tempo' => ['label' => 'Melewati Jatuh Tempo', 'count' => $counts['jatuh_tempo'], 'badge' => 'bg-danger'],
            'rusak' => ['label' => 'Rusak', 'count' => $counts['rusak'], 'badge' => 'bg-warning text-dark'],
            'hilang' => ['label' => 'Hilang', 'count' => $counts['hilang'], 'badge' => 'bg-dark'],
        ];
    @endphp
    @foreach($tabs as $key => $tab)
        <li class="nav-item">
            <a class="nav-link {{ $statusFilter === $key ? 'active' : 'bg-white border text-dark' }} btn-sm py-1 px-3 rounded-pill"
               href="{{ route('monitoring.index', array_filter(['status' => $key, 'kategori_id' => $kategoriId, 'q' => $search])) }}">
                {{ $tab['label'] }}
                <span class="badge rounded-pill {{ $statusFilter === $key ? 'bg-white text-primary' : $tab['badge'] }} ms-1">{{ $tab['count'] }}</span>
            </a>
        </li>
    @endforeach
</ul>

<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('monitoring.index') }}" method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kode barang, nama barang, atau QR...">
            </div>
            <div class="col-md-4">
                <select name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" @selected($kategoriId == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
                <a href="{{ route('monitoring.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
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
                        <th>Perlengkapan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Info Penyewa / Jatuh Tempo</th>
                        <th>Catatan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $item)
                        @php($activeTx = $item->activeDetailTransaksi?->transaksi)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama_barang }}" class="bridal-thumb">
                                    <div>
                                        <a href="{{ route('barang.show', $item) }}" class="fw-bold text-decoration-none">{{ $item->kode_barang }}</a>
                                        <div>{{ $item->nama_barang }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->kategori->nama_kategori }}</td>
                            <td><span class="badge rounded-pill {{ $item->status_badge_class }}">{{ $item->status_label }}</span></td>
                            <td>
                                @if($activeTx)
                                    <div class="fw-semibold">{{ $activeTx->penyewa->nama }}</div>
                                    <div class="text-muted">
                                        {{ $activeTx->no_transaksi }} • Tempo: {{ $activeTx->tanggal_jatuh_tempo->format('d/m/Y') }}
                                        @if($activeTx->isOverdue())
                                            <span class="badge bg-danger rounded-pill ms-1">{{ $activeTx->overdue_days }} hr terlambat</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ \Illuminate\Support\Str::limit($item->catatan ?? '-', 50) }}</td>
                            <td class="text-end text-nowrap">
                                @if($activeTx)
                                    <a href="{{ route('pengembalian.create', ['transaksi_id' => $activeTx->id]) }}" class="btn btn-primary btn-sm rounded-pill px-3">
                                        Proses Kembali
                                    </a>
                                @endif
                                <a href="{{ route('barang.show', $item) }}" class="btn btn-outline-secondary btn-sm rounded-pill">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada barang pada filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($barang->hasPages())
        <div class="card-footer bg-white">{{ $barang->links() }}</div>
    @endif
</div>
@endsection
