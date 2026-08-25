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
                        <h3 class="fw-bold mb-0">1,240</h3>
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
                        <h3 class="fw-bold mb-0">982</h3>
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
                        <h3 class="fw-bold mb-0">44</h3>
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
                        <h3 class="fw-bold mb-0">15</h3>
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
            <div>
                <button class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-qr-code-scan me-1"></i> Scan QR</button>
                <button class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Aset</button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Serial Number / SKU</th>
                            <th>Nama Perangkat</th>
                            <th>Kategori</th>
                            <th>Lokasi / Site</th>
                            <th>Stok / Unit</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-3"><span class="badge bg-dark-subtle text-dark">SN-OLT-88291</span></td>
                            <td class="fw-semibold">OLT ZTE C320 8-Port</td>
                            <td>Hardware Core</td>
                            <td>Gambir - Jakarta</td>
                            <td>4 Unit</td>
                            <td><span class="badge bg-success">Ready</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                                <button class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-outline-dark"><i class="bi bi-qr-code"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-3"><span class="badge bg-dark-subtle text-dark">SN-OTDR-1092</span></td>
                            <td class="fw-semibold">OTDR Anritsu MT9083</td>
                            <td>Alat Ukur</td>
                            <td>Gudang Utama</td>
                            <td>1 Unit</td>
                            <td><span class="badge bg-warning text-dark">Dipinjam Teknisi</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                                <button class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-outline-dark"><i class="bi bi-qr-code"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
