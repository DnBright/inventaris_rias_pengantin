@extends('layouts.app')

@section('title', 'Data Penyewa')
@section('page_title', 'Data Penyewa')
@section('page_subtitle', 'Kelola daftar penyewa dan pantau riwayat transaksi penyewaan')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('penyewa.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama, telepon, KTP...">
            <button type="submit" class="btn btn-outline-primary btn-sm">Cari</button>
            @if($search !== '')
                <a href="{{ route('penyewa.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>
        <a href="{{ route('penyewa.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i>Tambah Penyewa
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Penyewa</th>
                        <th>No. Telepon</th>
                        <th>Identitas</th>
                        <th>Alamat</th>
                        <th class="text-center">Total / Aktif</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penyewa as $p)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('penyewa.show', $p) }}" class="text-decoration-none">{{ $p->nama }}</a>
                            </td>
                            <td>
                                {{ $p->no_telepon }}
                                @if($p->whatsapp_number !== '')
                                    <a href="https://wa.me/{{ $p->whatsapp_number }}" target="_blank" rel="noopener" class="text-success ms-1" title="WhatsApp">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                @endif
                            </td>
                            <td class="small">{{ $p->identitas ?? '-' }}</td>
                            <td class="small text-muted">{{ \Illuminate\Support\Str::limit($p->alamat ?? '-', 45) }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $p->transaksi_count }} total</span>
                                @if($p->transaksi_aktif_count > 0)
                                    <span class="badge bg-primary">{{ $p->transaksi_aktif_count }} aktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('penyewa.show', $p) }}" class="btn btn-outline-primary btn-sm">Riwayat</a>
                                <a href="{{ route('penyewa.edit', $p) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data penyewa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($penyewa->hasPages())
        <div class="card-footer bg-white">{{ $penyewa->links() }}</div>
    @endif
</div>
@endsection
