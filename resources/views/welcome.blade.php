<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Inventory web - Icon Plus</title>

    <!-- CSS Bootstrap via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-center" style="padding-top: 100px;">
    <!-- 1. NAVBAR (Bagian Atas) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow-sm">
        <div class="container">
<!-- Brand / Logo + Teks -->
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
            <!-- Logo PLN / Icon+ (Ganti URL src dengan file logo lokal/online kamu) -->
            <img src="https://upload.wikimedia.org/wikipedia/commons/9/97/Logo_PLN.png"
                 alt="Logo PLN"
                 height="45"
                 class="d-inline-block align-text-top">
            ICON+ INVENTORY
        </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Data Barang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Laporan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2. HERO / UCAPAN SELAMAT DATANG (Bagian Atas) -->
    <section class="container my-5">
        <h1 class="text-primary fw-bold display-5">SELAMAT DATANG BROTHER AND SISTERS</h1>
        <h3 class="text-dark fs-5 mt-3">enjoy your time in this website</h3>
        <button class="btn btn-primary mt-3 px-4 py-2 text-dark fw-bold shadow-sm">Jelajahi Sekarang</button>
    </section>

    <!-- 3. DASHBOARD STATS (Ringkasan Data Inventory) -->
    <section class="container mt-5">
        <div class="row g-4 text-center">
            <!-- Card Total Barang -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <h6 class="text-muted text-uppercase fw-bold">Total Barang</h6>
                        <h2 class="text-primary fw-bold mt-2">1,240</h2>
                        <span class="badge bg-success-subtle text-success">Unit Terdata</span>
                    </div>
                </div>
            </div>

            <!-- Card Barang Masuk -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <h6 class="text-muted text-uppercase fw-bold">Barang Masuk (Bulan Ini)</h6>
                        <h2 class="text-success fw-bold mt-2">150</h2>
                        <span class="badge bg-info-subtle text-info">Update Hari Ini</span>
                    </div>
                </div>
            </div>

            <!-- Card Stok Kritis -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <h6 class="text-muted text-uppercase fw-bold">Stok Menipis</h6>
                        <h2 class="text-danger fw-bold mt-2">5</h2>
                        <span class="badge bg-danger-subtle text-danger">Perlu Restock</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. TABEL DATA INVENTORY (Diletakkan di sini agar sejajar dengan isi dashboard) -->
    <section class="container mb-5 text-start">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">

                <!-- Header Tabel & Tombol Tambah -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark m-0">Daftar Stok Barang</h5>
                    <button class="btn btn-primary btn-sm px-3">+ Tambah Barang Baru</button>
                </div>

                <!-- Tabel Bootstrap Responsive -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Material Number</th>
                                <th>Nama Barang</th>

                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><span class="badge bg-secondary-subtle text-secondary">BRG-001</span></td>
                                <td class="fw-semibold">Router Mikrotik CCR1009</td>
                                <td>Network Device</td>
                                <td>24 Unit</td>
                                <td><span class="badge bg-success">Aman</span></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm me-1 text-white">Edit</button>
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><span class="badge bg-secondary-subtle text-secondary">BRG-002</span></td>
                                <td class="fw-semibold">Kabel Fiber Optik 100m</td>
                                <td>Kabel & Aksesoris</td>
                                <td>3 Roll</td>
                                <td><span class="badge bg-danger">Menipis</span></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm me-1 text-white">Edit</button>
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><span class="badge bg-secondary-subtle text-secondary">BRG-003</span></td>
                                <td class="fw-semibold">Switch Cisco 24 Port</td>
                                <td>Network Device</td>
                                <td>12 Unit</td>
                                <td><span class="badge bg-success">Aman</span></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm me-1 text-white">Edit</button>
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </td>
                                <tr>
                                <td>4</td>
                                <td><span class="badge bg-secondary-subtle text-secondary">BRG-003</span></td>
                                <td class="fw-semibold">Wifi</td>
                                <td>Network Device</td>
                                <td>15 Unit</td>
                                <td><span class="badge bg-success">Aman</span></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm me-1 text-white">Edit</button>
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </section>

    <!-- 5. FOOTER (Bagian Bawah) -->
    <footer class="text-center text-muted py-4 mt-5 border-top bg-white">
        <div class="container">
            <p class="mb-0 small">&copy; 2026 PLN Icon Plus - Inventory Management System</p>
        </div>
    </footer>

    <!-- JS Bootstrap via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
