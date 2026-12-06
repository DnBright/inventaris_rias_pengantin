@extends('layouts.app')

@section('title', 'Detail Pengembalian')
@section('page_title', 'Detail Sesi Pengembalian')
@section('page_subtitle', 'Transaksi '.$pengembalian->transaksi->no_transaksi)

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Informasi Pemeriksaan</div>
            <div class="card-body small">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">No. Transaksi</dt>
                    <dd class="col-7 fw-bold">
                        <a href="{{ route('transaksi.show', $pengembalian->transaksi) }}" class="text-decoration-none">
                            {{ $pengembalian->transaksi->no_transaksi }}
                        </a>
                    </dd>

                    <dt class="col-5 text-muted">Penyewa</dt>
                    <dd class="col-7">{{ $pengembalian->transaksi->penyewa->nama }}</dd>

                    <dt class="col-5 text-muted">Waktu Periksa</dt>
                    <dd class="col-7">{{ $pengembalian->tanggal_pemeriksaan->format('d/m/Y H:i') }}</dd>

                    <dt class="col-5 text-muted">Petugas</dt>
                    <dd class="col-7">{{ $pengembalian->user->nama }}</dd>

                    <dt class="col-5 text-muted">Keterangan</dt>
                    <dd class="col-7 mb-0">{{ $pengembalian->keterangan ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Hasil Pemeriksaan Per Barang</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>Kode & Nama Barang</th>
                                <th>Kategori</th>
                                <th>Kondisi Kembali</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengembalian->detailPengembalian as $dp)
                                <tr>
                                    <td>
                                        <a href="{{ route('barang.show', $dp->detailTransaksi->barang) }}" class="fw-bold text-decoration-none">
                                            {{ $dp->detailTransaksi->barang->kode_barang }}
                                        </a>
                                        <div>{{ $dp->detailTransaksi->barang->nama_barang }}</div>
                                    </td>
                                    <td>{{ $dp->detailTransaksi->barang->kategori->nama_kategori }}</td>
                                    <td>
                                        <span class="badge {{ $dp->kondisi_badge_class }}">{{ $dp->kondisi_label }}</span>
                                    </td>
                                    <td>{{ $dp->catatan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
