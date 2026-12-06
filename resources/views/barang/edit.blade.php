@extends('layouts.app')

@section('title', 'Edit Barang')
@section('page_title', 'Edit Data Barang — '.$barang->kode_barang)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Form Edit Barang</div>
            <div class="card-body">
                <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="kategori_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select id="kategori_id" name="kategori_id" class="form-select" required>
                                @foreach($kategoriList as $kat)
                                    <option value="{{ $kat->id }}" @selected(old('kategori_id', $barang->kategori_id) == $kat->id)>{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="kode_barang" class="form-label fw-semibold">Kode Barang <span class="text-danger">*</span></label>
                            <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label for="nama_barang" class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="harga_sewa" class="form-label fw-semibold">Harga Sewa (Rp) <span class="text-danger">*</span></label>
                            <input type="number" id="harga_sewa" name="harga_sewa" value="{{ old('harga_sewa', $barang->harga_sewa) }}" min="0" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="qr_code" class="form-label fw-semibold">Identitas QR Code <span class="text-danger">*</span></label>
                            <input type="text" id="qr_code" name="qr_code" value="{{ old('qr_code', $barang->qr_code) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="kondisi" class="form-label fw-semibold">Kondisi Fisik <span class="text-danger">*</span></label>
                            <select id="kondisi" name="kondisi" class="form-select" @disabled($barang->hasUnreturnedActiveRental())>
                                @foreach(\App\Models\Barang::kondisiLabels() as $key => $label)
                                    <option value="{{ $key }}" @selected(old('kondisi', $barang->kondisi) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($barang->hasUnreturnedActiveRental())
                                <input type="hidden" name="kondisi" value="{{ $barang->kondisi }}">
                                <div class="form-text text-danger">Barang sedang disewa; kondisi diubah melalui menu Pengembalian Barang.</div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <label for="foto" class="form-label fw-semibold">Ganti Foto Barang (JPG/PNG/WEBP, Maks 2MB)</label>
                            <input type="file" id="foto" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                            @if($barang->hasUploadedFoto())
                                <div class="form-check mt-2">
                                    <input type="checkbox" class="form-check-input" id="hapus_foto" name="hapus_foto" value="1">
                                    <label class="form-check-label small text-danger" for="hapus_foto">
                                        Hapus foto unggahan (gunakan ilustrasi bawaan)
                                    </label>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4 d-flex align-items-center justify-content-center">
                            <img id="foto-preview" src="{{ $barang->foto_url }}" alt="{{ $barang->nama_barang }}" class="rounded-3 border" style="height: 88px; width: 120px; object-fit: cover;">
                        </div>
                        <div class="col-12">
                            <label for="catatan" class="form-label fw-semibold">Catatan</label>
                            <textarea id="catatan" name="catatan" rows="3" class="form-control">{{ old('catatan', $barang->catatan) }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                        <a href="{{ route('barang.show', $barang) }}" class="btn btn-outline-secondary rounded-pill px-3">Batal</a>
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
