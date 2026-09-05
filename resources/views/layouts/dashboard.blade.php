@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">Dashboard Inventaris</h3>
            <small class="text-muted">Monitoring aset & perangkat jaringan PLN Icon Plus</small>
        </div>
        <small class="text-muted"><i class="bi bi-house-door"></i> Home > Dashboard</small>
    </div>

    <!-- Cards Stats -->
    <div class="row g-3 mb-4">
    <div class="col-lg-3 col-6">
        <div class="card bg-primary text-white p-3 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">{{ $totalPerangkat }}</h3>
                    <p class="mb-0 fs-7">Total Perangkat Network</p>
                </div>
                <i class="bi bi-router fs-1 opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="card bg-success text-white p-3 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">{{ $terpasang }}</h3>
                    <p class="mb-0 fs-7">Terpasang di PoP/Site</p>
                </div>
                <i class="bi bi-check-circle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="card bg-warning text-dark p-3 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">{{ $dipinjam }}</h3>
                    <p class="mb-0 fs-7">Dipinjam Teknisi</p>
                </div>
                <i class="bi bi-person-gear fs-1 opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="card bg-danger text-white p-3 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-0">{{ $perluKalibrasi }}</h3>
                    <p class="mb-0 fs-7">Perlu Kalibrasi / Rusak</p>
                </div>
                <i class="bi bi-exclamation-triangle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

    <!-- Tabel Data Barang -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-cpu me-2 text-primary"></i> Data Aset Perangkat Terbaru</h6>
            <a href="{{ route('assets.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Aset</a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Serial Number / Material</th>
                            <th>Nama Perangkat</th>
                            <th>Kategori</th>
                            <th>Lokasi / Site</th>
                            <th>Stok / Unit</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
    @forelse ($assets as $asset)
    <tr>
        <td class="ps-3"><span class="badge bg-dark-subtle text-dark">{{ $asset->serial_number }}</span></td>
        <td class="fw-semibold">{{ $asset->nama_perangkat }}</td>
        <td>{{ $asset->kategori }}</td>
        <td>{{ $asset->lokasi }}</td>
        <td>{{ $asset->stok }} Unit</td>
        <td>
            @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
            @if ($asset->status == 'Ready')
                <span class="badge bg-success">{{ $asset->status }}</span>
            @else
                <span class="badge bg-warning text-dark">{{ $asset->status }}</span>
            @endif
        </td>
        <td class="text-center">
    <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
    <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>

    <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus data ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
    </form>
</td>
    </tr>
    @empty
    <tr>
        <td colspan="7" class="text-center py-4">Belum ada data perangkat.</td>
    </tr>
    @endforelse
</tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
