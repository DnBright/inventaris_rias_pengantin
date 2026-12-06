@extends('layouts.app')

@section('title', 'Scan QR Code Barang')
@section('page_title', 'Scan QR Code Perlengkapan')
@section('page_subtitle', 'Pindai QR Code melalui kamera smartphone atau masukkan kode barang secara manual')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Kamera Pemindai QR</div>
            <div class="card-body">
                <x-qr-scanner scannerId="main-qr-scanner" callbackName="handleMainQrScan" />
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">Hasil Identifikasi Barang</div>
            <div class="card-body" id="scan-result-box">
                <div class="text-center text-muted py-5">
                    <i class="bi bi-qr-code-scan display-4 text-primary opacity-50 d-block mb-3"></i>
                    <p class="mb-0">Arahkan kamera ke QR Code pada perlengkapan rias atau ketik kode barang untuk melihat foto, status &amp; informasi detail.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
window.handleMainQrScan = async function(code) {
    const resultBox = document.getElementById('scan-result-box');
    resultBox.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div><div class="small text-muted mt-2">Mencari data barang...</div></div>';

    try {
        const res = await fetch(`{{ route('api.qr-lookup') }}?code=${encodeURIComponent(code)}`, {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();

        if (!res.ok || !data.found) {
            resultBox.innerHTML = `<div class="alert alert-warning mb-0"><i class="bi bi-exclamation-triangle me-2"></i>${data.message || 'Barang tidak ditemukan.'}</div>`;
            return;
        }

        const b = data.barang;
        const statusBadge = {
            tersedia: 'bg-success',
            disewa: 'bg-primary',
            terlambat: 'bg-danger',
            rusak: 'bg-warning text-dark',
            hilang: 'bg-dark'
        }[b.status] || 'bg-secondary';

        let rentalHtml = '';
        if (data.active_rental) {
            const r = data.active_rental;
            rentalHtml = `
                <div class="alert ${r.is_overdue ? 'alert-danger' : 'alert-info'} mt-3 border-0 shadow-sm">
                    <div class="fw-bold mb-1">Sedang Disewa — ${r.no_transaksi}</div>
                    <div class="small">
                        Penyewa: <strong>${r.penyewa_nama}</strong> (${r.penyewa_telepon})<br>
                        Tgl Sewa: ${r.tanggal_sewa} • Jatuh Tempo: ${r.tanggal_jatuh_tempo}
                        ${r.is_overdue ? `<span class="badge bg-danger ms-1">Terlambat ${r.overdue_days} hari</span>` : ''}
                    </div>
                    <div class="mt-2 d-flex gap-2">
                        <a href="${r.return_url}" class="btn btn-primary btn-sm rounded-pill">Proses Pengembalian</a>
                        <a href="${r.transaksi_url}" class="btn btn-outline-dark btn-sm rounded-pill">Lihat Transaksi</a>
                    </div>
                </div>
            `;
        }

        const rentAction = b.is_available
            ? `<a href="{{ route('transaksi.create') }}?barang_id=${b.id}" class="btn btn-success btn-sm rounded-pill px-3"><i class="bi bi-bag-plus me-1"></i>Sewakan Barang Ini</a>`
            : '';

        resultBox.innerHTML = `
            <div class="d-flex flex-column flex-sm-row gap-3 mb-3 align-items-start">
                <img src="${b.foto_url}" alt="${b.nama_barang}" class="rounded-3 border bg-light" style="width: 128px; height: 96px; object-fit: cover;">
                <div class="flex-grow-1 w-100">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1">${b.kategori}</span>
                            <h2 class="h5 fw-bold mb-0">${b.kode_barang} — ${b.nama_barang}</h2>
                            <small class="text-muted font-monospace">QR: ${b.qr_code}</small>
                        </div>
                        <span class="badge rounded-pill ${statusBadge} fs-6">${b.status_label}</span>
                    </div>
                </div>
            </div>
            <dl class="row small mb-3">
                <dt class="col-sm-4 text-muted">Kondisi Fisik</dt>
                <dd class="col-sm-8">${b.kondisi_label}</dd>
                <dt class="col-sm-4 text-muted">Harga Sewa Satuan</dt>
                <dd class="col-sm-8 fw-semibold">Rp ${Number(b.harga_sewa).toLocaleString('id-ID')}</dd>
                <dt class="col-sm-4 text-muted">Catatan</dt>
                <dd class="col-sm-8">${b.catatan || '-'}</dd>
            </dl>
            <div class="d-flex flex-wrap gap-2">
                ${rentAction}
                <a href="${b.detail_url}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Buka Halaman Detail &amp; Riwayat</a>
            </div>
            ${rentalHtml}
        `;
    } catch (e) {
        resultBox.innerHTML = '<div class="alert alert-danger mb-0">Terjadi kesalahan saat menghubungi server.</div>';
    }
};
</script>
@endpush
@endsection
