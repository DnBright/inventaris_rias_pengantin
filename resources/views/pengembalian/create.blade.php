@extends('layouts.app')

@section('title', 'Proses Pengembalian Barang')
@section('page_title', 'Proses Pengembalian & Pemeriksaan Barang')
@section('page_subtitle', 'Pindai QR Code barang yang kembali dan catat kondisi pemeriksaan (mendukung pengembalian bertahap)')

@section('content')
<div class="card mb-4">
    <div class="card-header">1. Pilih Transaksi Penyewaan Aktif</div>
    <div class="card-body">
        <form action="{{ route('pengembalian.create') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-9">
                <label for="select-transaksi-id" class="form-label small text-muted mb-1">Transaksi Aktif / Sebagian Kembali</label>
                <select name="transaksi_id" id="select-transaksi-id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Pilih Transaksi Penyewaan Aktif ({{ $activeTransaksiList->count() }}) --</option>
                    @foreach($activeTransaksiList as $tx)
                        <option value="{{ $tx->id }}" @selected($selectedTransaksi?->id === $tx->id)>
                            {{ $tx->no_transaksi }} — {{ $tx->penyewa->nama }}
                            (Sisa {{ $tx->detailTransaksi->count() }} item | Jatuh Tempo: {{ $tx->tanggal_jatuh_tempo->format('d/m/Y') }})
                            @if($tx->isOverdue()) [TERLAMBAT {{ $tx->overdue_days }} HARI] @endif
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-primary w-100">Muat Data Transaksi</button>
            </div>
        </form>
    </div>
</div>

@if($selectedTransaksi)
    @php
        $unreturnedDetails = $selectedTransaksi->detailTransaksi->filter(fn($d) => $d->detailPengembalian === null);
        $returnedDetails = $selectedTransaksi->detailTransaksi->filter(fn($d) => $d->detailPengembalian !== null);
    @endphp

    <form action="{{ route('pengembalian.store') }}" method="POST" id="return-form">
        @csrf
        <input type="hidden" name="transaksi_id" value="{{ $selectedTransaksi->id }}">

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Info Transaksi</span>
                        <span class="badge {{ $selectedTransaksi->status_badge_class }}">
                            {{ $selectedTransaksi->isOverdue() ? 'Terlambat '.$selectedTransaksi->overdue_days.' hari' : $selectedTransaksi->status_label }}
                        </span>
                    </div>
                    <div class="card-body small">
                        <dl class="row mb-3">
                            <dt class="col-5 text-muted">No. Transaksi</dt>
                            <dd class="col-7 fw-bold">{{ $selectedTransaksi->no_transaksi }}</dd>
                            <dt class="col-5 text-muted">Penyewa</dt>
                            <dd class="col-7">{{ $selectedTransaksi->penyewa->nama }} ({{ $selectedTransaksi->penyewa->no_telepon }})</dd>
                            <dt class="col-5 text-muted">Tgl Sewa / Tempo</dt>
                            <dd class="col-7">{{ $selectedTransaksi->tanggal_sewa->format('d/m/Y') }} — {{ $selectedTransaksi->tanggal_jatuh_tempo->format('d/m/Y') }}</dd>
                        </dl>

                        <div class="mb-3">
                            <label for="tanggal_pemeriksaan" class="form-label fw-semibold">Tanggal & Jam Pemeriksaan <span class="text-danger">*</span></label>
                            <input type="datetime-local" id="tanggal_pemeriksaan" name="tanggal_pemeriksaan"
                                   value="{{ old('tanggal_pemeriksaan', now()->format('Y-m-d\TH:i')) }}" class="form-control form-control-sm" required>
                        </div>
                        <div>
                            <label for="keterangan" class="form-label fw-semibold">Catatan Sesi Pengembalian</label>
                            <textarea id="keterangan" name="keterangan" rows="2" class="form-control form-control-sm" placeholder="Catatan umum pengembalian...">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">2. Pindai QR Barang Dikembalikan</div>
                    <div class="card-body">
                        <x-qr-scanner scannerId="return-qr-scanner" callbackName="onReturnQrScanned" />
                        <div id="return-scan-feedback" class="mt-2"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>3. Barang Belum Kembali ({{ $unreturnedDetails->count() }} unit)</span>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="check-all-return-btn">
                            Centang Semua
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 44px;">Pilih</th>
                                        <th>Barang</th>
                                        <th style="width: 190px;">Kondisi Pemeriksaan</th>
                                        <th>Catatan Pemeriksaan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($unreturnedDetails as $idx => $detail)
                                        <tr class="return-item-row" data-detail-id="{{ $detail->id }}">
                                            <td>
                                                <input type="checkbox"
                                                       class="form-check-input return-checkbox"
                                                       id="ret-check-{{ $detail->id }}"
                                                       data-detail-id="{{ $detail->id }}">
                                                <input type="hidden"
                                                       class="return-input"
                                                       name="items[{{ $idx }}][detail_transaksi_id]"
                                                       value="{{ $detail->id }}"
                                                       disabled>
                                            </td>
                                            <td>
                                                <label for="ret-check-{{ $detail->id }}" class="fw-bold text-primary d-block mb-0" style="cursor:pointer;">
                                                    {{ $detail->barang->kode_barang }}
                                                </label>
                                                <div class="small">{{ $detail->barang->nama_barang }}</div>
                                                <span class="badge {{ $detail->barang->status_badge_class }} mt-1">{{ $detail->barang->status_label }}</span>
                                            </td>
                                            <td>
                                                <select name="items[{{ $idx }}][kondisi_kembali]" class="form-select form-select-sm return-input" disabled>
                                                    <option value="baik">Baik (Tersedia)</option>
                                                    <option value="rusak">Rusak</option>
                                                    <option value="belum_ditemukan">Belum Ditemukan (Hilang)</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="items[{{ $idx }}][catatan]" class="form-control form-control-sm return-input" placeholder="Catatan kondisi..." disabled>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Centang hanya barang yang kembali pada sesi ini untuk pengembalian bertahap.
                        </small>
                        <button type="submit" class="btn btn-primary fw-semibold">
                            <i class="bi bi-check2-square me-1"></i>Simpan Pemeriksaan Pengembalian
                        </button>
                    </div>
                </div>

                @if($returnedDetails->isNotEmpty())
                    <div class="card">
                        <div class="card-header text-muted">Sudah Dikembalikan Sebelumnya ({{ $returnedDetails->count() }} unit)</div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush small">
                                @foreach($returnedDetails as $rd)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $rd->barang->kode_barang }}</strong> — {{ $rd->barang->nama_barang }}
                                            @if($rd->detailPengembalian->catatan)
                                                <div class="text-muted">{{ $rd->detailPengembalian->catatan }}</div>
                                            @endif
                                        </div>
                                        <span class="badge {{ $rd->detailPengembalian->kondisi_badge_class }}">
                                            {{ $rd->detailPengembalian->kondisi_label }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
    (function() {
        const feedbackEl = document.getElementById('return-scan-feedback');

        function toggleRowInputs(row, checked) {
            row.querySelectorAll('.return-input').forEach((el) => {
                el.disabled = !checked;
            });
            row.classList.toggle('table-primary', checked);
        }

        document.querySelectorAll('.return-checkbox').forEach((cb) => {
            cb.addEventListener('change', function() {
                const row = this.closest('.return-item-row');
                toggleRowInputs(row, this.checked);
            });
        });

        document.getElementById('check-all-return-btn')?.addEventListener('click', () => {
            const checkboxes = document.querySelectorAll('.return-checkbox');
            const allChecked = Array.from(checkboxes).every((c) => c.checked);
            checkboxes.forEach((cb) => {
                cb.checked = !allChecked;
                toggleRowInputs(cb.closest('.return-item-row'), cb.checked);
            });
        });

        window.onReturnQrScanned = async function(code) {
            try {
                const url = `{{ route('api.pengembalian.match-qr', $selectedTransaksi) }}?code=${encodeURIComponent(code)}`;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();

                if (!res.ok || !data.matched) {
                    feedbackEl.innerHTML = `<div class="alert alert-warning py-2 px-3 small mb-0"><i class="bi bi-exclamation-triangle-fill me-1"></i>${data.message}</div>`;
                    return;
                }

                const cb = document.getElementById('ret-check-' + data.detail_transaksi_id);
                if (cb) {
                    cb.checked = true;
                    toggleRowInputs(cb.closest('.return-item-row'), true);
                    cb.closest('.return-item-row').scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                feedbackEl.innerHTML = `<div class="alert alert-success py-2 px-3 small mb-0"><i class="bi bi-check-circle-fill me-1"></i>${data.message}</div>`;
            } catch (err) {
                feedbackEl.innerHTML = `<div class="alert alert-danger py-2 px-3 small mb-0">Gagal memeriksa QR Code pada server.</div>`;
            }
        };
    })();
    </script>
    @endpush
@endif
@endsection
