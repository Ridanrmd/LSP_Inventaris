<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .sidebar {
            background: #34495e;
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
            background: #2c3e50;
        }
        .content {
            padding: 30px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <span class="navbar-brand mb-0 h1">Dashboard Petugas - Inventaris</span>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('petugas.items.create') }}" class="btn btn-light btn-sm">Tambah Barang</a>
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
                <h5 class="mb-3">Menu Petugas</h5>
                <a href="#items">📦 Kelola Barang</a>
                <a href="#loans">📋 Proses Peminjaman</a>
                <a href="#status">✅ Status Barang</a>
                <a href="#returns">🔄 Pengembalian</a>
            </div>

            <!-- Content -->
            <div class="col-md-10 content">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card border-left-primary">
                            <div class="card-body">
                                <h5 class="card-title">Barang Total</h5>
                                <p class="card-text" style="font-size: 24px;"><strong>150</strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-left-warning">
                            <div class="card-body">
                                <h5 class="card-title">Permintaan Menunggu</h5>
                                <p class="card-text" style="font-size: 24px;"><strong>8</strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-left-info">
                            <div class="card-body">
                                <h5 class="card-title">Barang Rusak</h5>
                                <p class="card-text" style="font-size: 24px;"><strong>3</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4>Tugas Petugas Inventaris:</h4>
                        <a href="{{ route(auth()->user()->role.'.items.create') }}" class="btn btn-primary">Tambah Barang</a>
                    </div>
                    <ul>
                        <li>✅ Menambah, mengedit, dan menghapus data barang</li>
                        <li>✅ Memproses dan menyetujui permintaan peminjaman</li>
                        <li>✅ Mencatat pengembalian barang</li>
                        <li>✅ Memperbarui status barang (tersedia, dipinjam, rusak)</li>
                        <li>✅ Membuat laporan kondisi inventaris</li>
                    </ul>
                </div>

                <div class="mt-5">
                    <h5>Permintaan Peminjaman Terbaru:</h5>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Peminjam</th>
                                <th>Barang</th>
                                <th>Tanggal Permintaan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Budi Santoso</td>
                                <td>Proyektor</td>
                                <td>05 May 2026</td>
                                <td><span class="badge bg-warning">Menunggu</span></td>
                                <td>
                                    <button class="btn btn-sm btn-success">Setujui</button>
                                    <button class="btn btn-sm btn-danger">Tolak</button>
                                </td>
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
