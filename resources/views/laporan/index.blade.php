@extends('layouts.app')

@section('title', 'Laporan & Ekspor')
@section('page_title', 'Laporan Inventaris & Penyewaan')
@section('page_subtitle', 'Filter rentang tanggal, cetak langsung, atau ekspor ke CSV / PDF')

@section('content')
<div class="card mb-4">
    <div class="card-header">Filter Laporan</div>
    <div class="card-body">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Jenis Laporan</label>
                <select name="jenis" class="form-select form-select-sm">
                    <option value="penyewaan" @selected($jenis === 'penyewaan')>Transaksi Penyewaan</option>
                    <option value="pengembalian" @selected($jenis === 'pengembalian')>Pengembalian Barang</option>
                    <option value="keterlambatan" @selected($jenis === 'keterlambatan')>Keterlambatan / Jatuh Tempo</option>
                    <option value="kerusakan_kehilangan" @selected($jenis === 'kerusakan_kehilangan')>Kerusakan & Kehilangan</option>
                    <option value="inventaris" @selected($jenis === 'inventaris')>Inventaris Barang</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Kategori (Inventaris)</label>
                <select name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" @selected($kategoriId == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-funnel me-1"></i>Tampilkan
                </button>
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <div class="fw-bold">{{ $judul }}</div>
            <small class="text-muted">
                Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}
                • {{ $summaryText }}
            </small>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @php($queryParams = request()->only(['jenis', 'tanggal_mulai', 'tanggal_selesai', 'status', 'kategori_id']))
            <a href="{{ route('laporan.print', $queryParams) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-printer me-1"></i>Print View
            </a>
            <a href="{{ route('laporan.export-csv', $queryParams) }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-filetype-csv me-1"></i>Ekspor CSV
            </a>
            <a href="{{ route('laporan.export-pdf', $queryParams) }}" class="btn btn-danger btn-sm">
                <i class="bi bi-filetype-pdf me-1"></i>Ekspor PDF
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead>
                    <tr>
                        @foreach($headers as $head)
                            <th>{{ $head }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            @foreach($row as $cell)
                                <td>{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($headers) }}" class="text-center text-muted py-4">
                                Tidak ada data laporan pada filter/rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
