@extends('layouts.app')

@section('title', 'Buat Transaksi Penyewaan')
@section('page_title', 'Buat Transaksi Penyewaan Baru')
@section('page_subtitle', 'Pilih penyewa dan tambahkan barang satuan via Scan QR atau daftar barang tersedia')

@section('content')
<form action="{{ route('transaksi.store') }}" method="POST" id="rental-form">
    @csrf
    <div class="row g-4">
        {{-- Kolom Kiri: Info Transaksi & QR Scanner --}}
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header">1. Informasi Transaksi & Penyewa</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="no_transaksi" class="form-label fw-semibold small">No. Transaksi <span class="text-danger">*</span></label>
                        <input type="text" id="no_transaksi" name="no_transaksi" value="{{ old('no_transaksi', $suggestedNoTransaksi) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="penyewa_id" class="form-label fw-semibold small">Penyewa <span class="text-danger">*</span></label>
                            <a href="{{ route('penyewa.create') }}" target="_blank" class="small text-decoration-none">+ Tambah Penyewa Baru</a>
                        </div>
                        <select id="penyewa_id" name="penyewa_id" class="form-select" required>
                            <option value="">-- Pilih Penyewa --</option>
                            @foreach($penyewaList as $p)
                                <option value="{{ $p->id }}" @selected(old('penyewa_id') == $p->id)>
                                    {{ $p->nama }} ({{ $p->no_telepon }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="tanggal_sewa" class="form-label fw-semibold small">Tanggal Sewa <span class="text-danger">*</span></label>
                            <input type="date" id="tanggal_sewa" name="tanggal_sewa" value="{{ old('tanggal_sewa', now()->toDateString()) }}" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label for="tanggal_jatuh_tempo" class="form-label fw-semibold small">Jatuh Tempo <span class="text-danger">*</span></label>
                            <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', now()->addDays(3)->toDateString()) }}" class="form-control" required>
                        </div>
                    </div>
                    <div>
                        <label for="catatan" class="form-label fw-semibold small">Catatan Transaksi</label>
                        <textarea id="catatan" name="catatan" rows="2" class="form-control" placeholder="Catatan acara atau kelengkapan...">{{ old('catatan') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">2. Tambah Barang via Scan QR Code</div>
                <div class="card-body">
                    <x-qr-scanner scannerId="rental-qr-scanner" callbackName="onRentalQrScanned" />
                    <div id="rental-scan-feedback" class="mt-2"></div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Pilih Manual & Keranjang Barang --}}
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header">3. Tambah Barang dari Daftar Tersedia</div>
                <div class="card-body">
                    <div class="input-group">
                        <select id="manual-barang-select" class="form-select">
                            <option value="">-- Pilih Perlengkapan yang Tersedia ({{ $barangTersedia->count() }} unit) --</option>
                            @foreach($barangTersedia as $b)
                                <option value="{{ $b->id }}"
                                        data-kode="{{ $b->kode_barang }}"
                                        data-nama="{{ $b->nama_barang }}"
                                        data-kategori="{{ $b->kategori->nama_kategori }}"
                                        data-harga="{{ $b->harga_sewa }}">
                                    {{ $b->kode_barang }} — {{ $b->nama_barang }} (Rp {{ number_format($b->harga_sewa, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button" id="add-manual-barang-btn" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-1"></i>Tambah
                        </button>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>4. Daftar Barang Disewa (<span id="cart-count">0</span> unit)</span>
                    <span class="fw-bold text-primary">Total: Rp <span id="cart-total">0</span></span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="cart-table">
                            <thead>
                                <tr>
                                    <th>Kode & Barang</th>
                                    <th>Kategori</th>
                                    <th style="width: 170px;">Harga Sewa (Rp)</th>
                                    <th style="width: 60px;"></th>
                                </tr>
                            </thead>
                            <tbody id="cart-tbody">
                                <tr id="cart-empty-row">
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Belum ada barang dipilih. Pindai QR Code atau pilih barang dari daftar tersedia.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold" id="submit-rental-btn">
                        <i class="bi bi-check2-circle me-1"></i>Konfirmasi & Simpan Penyewaan
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
(function() {
    const cart = new Map();
    const tbody = document.getElementById('cart-tbody');
    const emptyRow = document.getElementById('cart-empty-row');
    const countEl = document.getElementById('cart-count');
    const totalEl = document.getElementById('cart-total');
    const feedbackEl = document.getElementById('rental-scan-feedback');
    const selectEl = document.getElementById('manual-barang-select');

    function renderCart() {
        tbody.querySelectorAll('tr.cart-item-row').forEach((tr) => tr.remove());
        if (cart.size === 0) {
            emptyRow.classList.remove('d-none');
            countEl.textContent = '0';
            totalEl.textContent = '0';
            return;
        }
        emptyRow.classList.add('d-none');

        let idx = 0;
        let total = 0;
        cart.forEach((item) => {
            total += Number(item.harga_sewa || 0);
            const tr = document.createElement('tr');
            tr.className = 'cart-item-row';
            tr.innerHTML = `
                <td>
                    <input type="hidden" name="items[${idx}][barang_id]" value="${item.id}">
                    <div class="fw-bold text-primary">${item.kode_barang}</div>
                    <div class="small">${item.nama_barang}</div>
                </td>
                <td class="small text-muted">${item.kategori}</td>
                <td>
                    <input type="number" min="0" class="form-control form-control-sm cart-price-input"
                           name="items[${idx}][harga_sewa]" value="${item.harga_sewa}" data-id="${item.id}" required>
                </td>
                <td class="text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-cart-btn" data-id="${item.id}">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            idx++;
        });

        countEl.textContent = String(cart.size);
        totalEl.textContent = total.toLocaleString('id-ID');
    }

    tbody.addEventListener('input', (e) => {
        if (e.target.classList.contains('cart-price-input')) {
            const id = Number(e.target.dataset.id);
            const entry = cart.get(id);
            if (entry) {
                entry.harga_sewa = Math.max(0, Number(e.target.value || 0));
                let sum = 0;
                cart.forEach((v) => sum += Number(v.harga_sewa || 0));
                totalEl.textContent = sum.toLocaleString('id-ID');
            }
        }
    });

    tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('.remove-cart-btn');
        if (btn) {
            cart.delete(Number(btn.dataset.id));
            renderCart();
        }
    });

    function addBarangToCart(item) {
        if (cart.has(item.id)) {
            showFeedback('warning', `Barang ${item.kode_barang} sudah ada di daftar sewa.`);
            return;
        }
        cart.set(item.id, {
            id: Number(item.id),
            kode_barang: item.kode_barang,
            nama_barang: item.nama_barang,
            kategori: item.kategori,
            harga_sewa: Number(item.harga_sewa || 0),
        });
        renderCart();
        showFeedback('success', `Berhasil menambahkan ${item.kode_barang} — ${item.nama_barang}.`);
    }

    function showFeedback(type, message) {
        feedbackEl.innerHTML = `<div class="alert alert-${type} py-2 px-3 small mb-0">${message}</div>`;
    }

    document.getElementById('add-manual-barang-btn').addEventListener('click', () => {
        const opt = selectEl.selectedOptions[0];
        if (!opt || !opt.value) return;
        addBarangToCart({
            id: Number(opt.value),
            kode_barang: opt.dataset.kode,
            nama_barang: opt.dataset.nama,
            kategori: opt.dataset.kategori,
            harga_sewa: Number(opt.dataset.harga || 0),
        });
        selectEl.value = '';
    });

    window.onRentalQrScanned = async function(code) {
        try {
            const res = await fetch(`{{ route('api.qr-lookup') }}?code=${encodeURIComponent(code)}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (!res.ok || !data.found) {
                showFeedback('danger', data.message || 'Barang tidak ditemukan.');
                return;
            }
            const b = data.barang;
            if (!b.is_available) {
                showFeedback('danger', `Barang ${b.kode_barang} (${b.nama_barang}) berstatus "${b.status_label}" dan tidak dapat disewa saat ini.`);
                return;
            }
            addBarangToCart(b);
        } catch (err) {
            showFeedback('danger', 'Gagal memeriksa QR Code barang.');
        }
    };

    @if($preselectedBarangId)
        (function() {
            const opt = selectEl.querySelector('option[value="{{ $preselectedBarangId }}"]');
            if (opt) {
                addBarangToCart({
                    id: Number(opt.value),
                    kode_barang: opt.dataset.kode,
                    nama_barang: opt.dataset.nama,
                    kategori: opt.dataset.kategori,
                    harga_sewa: Number(opt.dataset.harga || 0),
                });
            }
        })();
    @endif
})();
</script>
@endpush
@endsection
