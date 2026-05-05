<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar {
            background: #2c3e50;
            min-height: 100vh;
            color: white;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 5px;
        }
        .sidebar a:hover {
            background: #34495e;
        }
        .content {
            padding: 30px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Dashboard Admin - Inventaris</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <h5 class="mb-3">Menu Admin</h5>
                <a href="#items">📦 Manajemen Barang</a>
                <a href="#loans">📋 Peminjaman</a>
                <a href="#reports">📊 Laporan</a>
                <a href="#logs">📝 Log Aktivitas</a>
                <a href="#users">👥 Manajemen User</a>
            </div>

            <!-- Content -->
            <div class="col-md-10 content">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <h5 class="card-title">Total Barang</h5>
                                <p class="card-text" style="font-size: 28px;"><strong>150</strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <h5 class="card-title">Barang Tersedia</h5>
                                <p class="card-text" style="font-size: 28px;"><strong>120</strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning">
                            <div class="card-body">
                                <h5 class="card-title">Sedang Dipinjam</h5>
                                <p class="card-text" style="font-size: 28px;"><strong>25</strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-danger">
                            <div class="card-body">
                                <h5 class="card-title">Rusak/Hilang</h5>
                                <p class="card-text" style="font-size: 28px;"><strong>5</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mt-4">
                    <h4>Fitur yang Tersedia untuk Admin:</h4>
                    <ul>
                        <li>Memantau semua data barang, peminjaman, dan pengguna</li>
                        <li>Melihat log aktivitas sistem</li>
                        <li>Membuat laporan analisis dan rekap inventaris</li>
                        <li>Mengelola akun pengguna (staf & petugas)</li>
                        <li>Melihat statistik dan dashboard analytics</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
