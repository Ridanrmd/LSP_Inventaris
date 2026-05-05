<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .sidebar {
            background: #2980b9;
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
            background: #1f618d;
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
            <span class="navbar-brand mb-0 h1">Dashboard Pengguna - Inventaris</span>
            <div>
                <span class="text-white me-3">Halo, {{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <h5 class="mb-3">Menu</h5>
                <a href="#inventory">📦 Daftar Barang</a>
                <a href="#requests">📝 Permintaan Saya</a>
                <a href="#history">📜 Riwayat</a>
            </div>

            <!-- Content -->
            <div class="col-md-10 content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-left-success">
                            <div class="card-body">
                                <h5 class="card-title">Barang Tersedia</h5>
                                <p class="card-text" style="font-size: 28px;"><strong>120</strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-left-info">
                            <div class="card-body">
                                <h5 class="card-title">Peminjaman Aktif</h5>
                                <p class="card-text" style="font-size: 28px;"><strong>2</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mt-4">
                    <h4>Yang bisa Anda lakukan:</h4>
                    <ul>
                        <li>👁️ Melihat daftar barang yang tersedia</li>
                        <li>📋 Membuat permintaan peminjaman barang</li>
                        <li>✅ Melacak status permintaan peminjaman Anda</li>
                        <li>📜 Melihat riwayat peminjaman</li>
                    </ul>
                </div>

                <div class="mt-5">
                    <h5>Barang Tersedia untuk Dipinjam:</h5>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Jumlah Tersedia</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Proyektor</td>
                                <td>Elektronik</td>
                                <td>5</td>
                                <td><button class="btn btn-sm btn-primary">Ajukan Peminjaman</button></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Laptop</td>
                                <td>Elektronik</td>
                                <td>8</td>
                                <td><button class="btn btn-sm btn-primary">Ajukan Peminjaman</button></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Meja</td>
                                <td>Furniture</td>
                                <td>10</td>
                                <td><button class="btn btn-sm btn-primary">Ajukan Peminjaman</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    <h5>Status Permintaan Anda:</h5>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Barang</th>
                                <th>Tanggal Permintaan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Proyektor</td>
                                <td>02 May 2026</td>
                                <td><span class="badge bg-success">Disetujui</span></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Laptop</td>
                                <td>04 May 2026</td>
                                <td><span class="badge bg-warning">Menunggu</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
