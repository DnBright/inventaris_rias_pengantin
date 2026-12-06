@extends('layouts.app')

@section('title', 'Tambah Penyewa')
@section('page_title', 'Tambah Data Penyewa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Form Tambah Penyewa</div>
            <div class="card-body">
                <form action="{{ route('penyewa.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="no_telepon" class="form-label fw-semibold">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}" class="form-control" placeholder="0812xxxxxxxx" required>
                    </div>
                    <div class="mb-3">
                        <label for="identitas" class="form-label fw-semibold">Identitas (NIK / SIM / KTP)</label>
                        <input type="text" id="identitas" name="identitas" value="{{ old('identitas') }}" class="form-control" placeholder="Misal: KTP 3273...">
                    </div>
                    <div class="mb-4">
                        <label for="alamat" class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" rows="3" class="form-control">{{ old('alamat') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Penyewa</button>
                        <a href="{{ route('penyewa.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
