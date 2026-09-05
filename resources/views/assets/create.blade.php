@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">Tambah Aset Baru</h3>
            <small class="text-muted">Input data perangkat jaringan baru</small>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('assets.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Serial Number / SKU</label>
                    <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number') }}" placeholder="Contoh: SN-OLT-88291">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Perangkat</label>
                    <input type="text" name="nama_perangkat" class="form-control" value="{{ old('nama_perangkat') }}" placeholder="Contoh: OLT ZTE C320 8-Port">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <input type="text" name="kategori" class="form-control" value="{{ old('kategori') }}" placeholder="Contoh: Hardware Core">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Lokasi / Site</label>
                    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}" placeholder="Contoh: Gambir - Jakarta">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stok / Unit</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok') }}" min="0" placeholder="Contoh: 4">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="Ready" {{ old('status') == 'Ready' ? 'selected' : '' }}>Ready</option>
                        <option value="Dipinjam Teknisi" {{ old('status') == 'Dipinjam Teknisi' ? 'selected' : '' }}>Dipinjam Teknisi</option>
                        <option value="Perlu Kalibrasi" {{ old('status') == 'Perlu Kalibrasi' ? 'selected' : '' }}>Perlu Kalibrasi</option>
                        <option value="Rusak" {{ old('status') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>
@endsection
