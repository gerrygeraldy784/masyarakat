<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            padding: 1rem;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            flex: 1;
            padding: 2rem;
            background-color: #f8f9fa;
        }
        .card-header .btn {
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
<div class="sidebar">
    <h4>Admin Panel</h4>
    <a href="#dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="#penduduk"><i class="fas fa-users"></i> Data Penduduk</a>
    <a href="#kk"><i class="fas fa-id-card"></i> Data Kartu Keluarga</a>
    <hr>
    <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="content">
    <h2 class="mb-4" id="dashboard">Selamat Datang, <?php echo $_SESSION['user']; ?>!</h2>

    <!-- Data Penduduk -->
    <div id="penduduk" class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-users"></i> Data Penduduk</span>
            <div>
                <button class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Tambah</button>
                <button class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> Lihat Data</button>
                <button class="btn btn-secondary btn-sm"><i class="fas fa-sync-alt"></i> Refresh</button>
                <button class="btn btn-danger btn-sm"><i class="fas fa-print"></i> Cetak</button>
            </div>
        </div>
        <div class="card-body">
            <p>Konten Data Penduduk akan ditampilkan di sini.</p>
        </div>
    </div>

    <!-- Data Kartu Keluarga -->
    <div id="kk" class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-id-card"></i> Data Kartu Keluarga</span>
            <div>
                <button class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Tambah</button>
                <button class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> Lihat Data</button>
                <button class="btn btn-secondary btn-sm"><i class="fas fa-sync-alt"></i> Refresh</button>
                <button class="btn btn-danger btn-sm"><i class="fas fa-print"></i> Cetak</button>
            </div>
        </div>
        <div class="card-body">
            <p>Konten Data Kartu Keluarga akan ditampilkan di sini.</p>
        </div>
    </div>
</div>
</body>
</html>
