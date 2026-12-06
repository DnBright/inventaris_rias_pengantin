@extends('layouts.app')

@section('title', 'Kategori Barang')
@section('page_title', 'Kategori Barang')
@section('page_subtitle', 'Kelola pengelompokan perlengkapan rias pengantin')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('kategori.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari kategori...">
            <button type="submit" class="btn btn-outline-primary btn-sm">Cari</button>
            @if($search !== '')
                <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th class="text-center">Jumlah Barang</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $index => $kat)
                        <tr>
                            <td>{{ $kategori->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $kat->nama_kategori }}</td>
                            <td class="text-muted small">{{ $kat->keterangan ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $kat->barang_count }} unit
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('kategori.edit', $kat) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('kategori.destroy', $kat) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kategori barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($kategori->hasPages())
        <div class="card-footer bg-white">{{ $kategori->links() }}</div>
    @endif
</div>
@endsection
