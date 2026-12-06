@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page_title', 'Tambah Data Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Form Tambah Perlengkapan Rias Pengantin</div>
            <div class="card-body">
                <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="kategori_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select id="kategori_id" name="kategori_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoriList as $kat)
                                    <option value="{{ $kat->id }}" @selected(old('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="kode_barang" class="form-label fw-semibold">Kode Barang Unik <span class="text-danger">*</span></label>
                            <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang') }}" class="form-control" placeholder="Misal: KB-006, MK-004" required>
                        </div>
                        <div class="col-md-8">
                            <label for="nama_barang" class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" class="form-control" placeholder="Misal: Kebaya Akad Putih Payet Size L" required>
                        </div>
                        <div class="col-md-4">
                            <label for="harga_sewa" class="form-label fw-semibold">Harga Sewa (Rp) <span class="text-danger">*</span></label>
                            <input type="number" id="harga_sewa" name="harga_sewa" value="{{ old('harga_sewa', 0) }}" min="0" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="qr_code" class="form-label fw-semibold">Identitas QR Code</label>
                            <input type="text" id="qr_code" name="qr_code" value="{{ old('qr_code') }}" class="form-control" placeholder="Kosongkan untuk otomatis: QR-[KODE]">
                            <div class="form-text">Jika dikosongkan, sistem otomatis mengisi <code>QR-[KODE_BARANG]</code>.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="kondisi" class="form-label fw-semibold">Kondisi Awal <span class="text-danger">*</span></label>
                            <select id="kondisi" name="kondisi" class="form-select" required>
                                <option value="baik" @selected(old('kondisi', 'baik') === 'baik')>Baik (Tersedia untuk disewa)</option>
                                <option value="rusak" @selected(old('kondisi') === 'rusak')>Rusak (Perlu perbaikan)</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label for="foto" class="form-label fw-semibold">Foto Barang (JPG/PNG/WEBP, Maks 2MB)</label>
                            <input type="file" id="foto" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">Jika tidak diunggah, sistem menampilkan ilustrasi bawaan sesuai jenis barang.</div>
                        </div>
                        <div class="col-md-4 d-flex align-items-center justify-content-center">
                            <img id="foto-preview" src="{{ asset('assets/barang/default-bridal.svg') }}" alt="Preview Foto" class="rounded-3 border" style="height: 88px; width: 120px; object-fit: cover;">
                        </div>
                        <div class="col-12">
                            <label for="catatan" class="form-label fw-semibold">Catatan Perawatan / Kelengkapan</label>
                            <textarea id="catatan" name="catatan" rows="3" class="form-control">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan &amp; Generate QR Code</button>
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('foto')?.addEventListener('change', function(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (ev) => {
        document.getElementById('foto-preview').src = ev.target.result;
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
@endsection
