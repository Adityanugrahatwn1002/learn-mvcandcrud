<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Icon Plus</title>

    <!-- CSS Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
     body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f9;
}

/* Batasi ukuran gambar logo agar tidak meluap */
.header-logo {
    max-height: 24px !important;
    max-width: 24px !important;
    width: auto !important;
    height: auto !important;
    object-fit: contain;
    display: block;
}

.logo-container {
    width: 32px;
    height: 32px;
    box-shadow: 0 1px 3px rgba(255, 255, 255, 0.2);
    overflow: hidden;
}

.tracking-wide {
    letter-spacing: 0.5px;
}

/* Header khas PLN Icon Plus */
.main-header {
    background-color: #0082C6; /* Biru PLN */
    height: 55px;
    z-index: 1030;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Sidebar Navy Dark */
.main-sidebar {
    width: 240px;
    background-color: #1A2B3C;
    min-height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 55px;
    z-index: 1020;
}

.user-panel {
    padding: 15px;
    color: #fff;
    border-bottom: 1px solid #2a3f54;
}

.sidebar-header {
    color: #73879C;
    background: #111e2b;
    padding: 10px 15px;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 0.5px;
}

.sidebar-menu a {
    color: #b4c6d8;
    text-decoration: none;
    padding: 12px 18px;
    display: block;
    font-size: 14px;
    transition: all 0.2s;
}

.sidebar-menu a:hover, .sidebar-menu a.active {
    color: #fff;
    background-color: #00A3E0; /* Cyan Highlight */
    border-left: 4px solid #FFE800; /* Yellow Accent */
}

.content-wrapper {
    margin-left: 240px;
    padding: 25px;
    margin-top: 55px;
}
    </style>
</head>
<body>

    <!-- Header -->
    @include('layouts.header')

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Konten Utama -->
    <main class="content-wrapper">
        @yield('content')
    </main>

    <!-- JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
