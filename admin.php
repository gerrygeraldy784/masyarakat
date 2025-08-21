<?php
session_start();

// === Database Connection ===
function getConnection() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "masyarakat"; // Ganti dengan nama database kamu

    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    return $conn;
}

// === Data Query ===
function searchUsers($search) {
    $conn = getConnection();
    $users = [];
    $search = $conn->real_escape_string($search);
    $sql = "SELECT * FROM warga";

    if (!empty($search)) {
        $sql .= " WHERE nik LIKE '%$search%' OR nama LIKE '%$search%' OR nomor_kk LIKE '%$search%'";
    }

    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }

    $conn->close();
    return $users;
}

function getTotalUsers() {
    $conn = getConnection();
    $result = $conn->query("SELECT COUNT(*) as total FROM warga");
    $row = $result->fetch_assoc();
    $conn->close();
    return $row['total'];
}

function getMaleCount() {
    $conn = getConnection();
    $result = $conn->query("SELECT COUNT(*) as total FROM warga WHERE jenis_kelamin = 'Laki-laki'");
    $row = $result->fetch_assoc();
    $conn->close();
    return $row['total'];
}

function getFemaleCount() {
    $conn = getConnection();
    $result = $conn->query("SELECT COUNT(*) as total FROM warga WHERE jenis_kelamin = 'Perempuan'");
    $row = $result->fetch_assoc();
    $conn->close();
    return $row['total'];
}

function getKKCount() {
    $conn = getConnection();
    $result = $conn->query("SELECT COUNT(DISTINCT nomor_kk) as total FROM warga");
    $row = $result->fetch_assoc();
    $conn->close();
    return $row['total'];
}

function getStatusColor($status) {
    switch ($status) {
        case 'Menikah': return 'success';
        case 'Belum Menikah': return 'warning';
        case 'Cerai Hidup': return 'info';
        case 'Cerai Mati': return 'secondary';
        default: return 'primary';
    }
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$users = searchUsers($search);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pencarian Data Penduduk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .search-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .card { box-shadow: 0 4px 6px rgba(0,0,0,0.1); border: none; border-radius: 10px; }
        .btn-search { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 25px; padding: 10px 30px; }
        .form-control { border-radius: 25px; border: 2px solid #e9ecef; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25); }
        .table th { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .stats-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="search-container text-white text-center position-relative">
                <div class="d-flex justify-content-end gap-2 position-absolute top-0 end-0 m-3">
                    <a href="settingAdmin.php" class="btn btn-warning">
                        <i class="fas fa-gear me-1"></i>
                        Setting Admin
                    </a>
                    <a href="<?php echo isset($_SESSION['user']) ? 'logout.php' : 'login.php'; ?>" class="btn btn-danger">
                        <i class="fas fa-sign-<?php echo isset($_SESSION['user']) ? 'out' : 'in'; ?>-alt me-1"></i>
                        <?php echo isset($_SESSION['user']) ? 'Logout' : 'Login'; ?>
                    </a>
                </div>
                <h1><i class="fas fa-users me-2"></i>Dashboard Admin Data Penduduk</h1>
                <p class="mb-0">Data Kependudukan RT 01</p>
            </div>
        </div>
    </div>

    <!-- Rest of the code remains the same -->
    <!-- Search -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    <input type="text" class="form-control" name="search" placeholder="Cari berdasarkan NIK, Nama, atau Nomor KK..." value="<?php echo htmlspecialchars($search); ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-search text-white w-100">
                                    <i class="fas fa-search me-2"></i>Cari
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stats-card text-center">
                <div class="card-body">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h4><?php echo getTotalUsers(); ?></h4>
                    <p>Total Penduduk</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card text-center">
                <div class="card-body">
                    <i class="fas fa-male fa-2x mb-2"></i>
                    <h4><?php echo getMaleCount(); ?></h4>
                    <p>Laki-laki</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card text-center">
                <div class="card-body">
                    <i class="fas fa-female fa-2x mb-2"></i>
                    <h4><?php echo getFemaleCount(); ?></h4>
                    <p>Perempuan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card text-center">
                <div class="card-body">
                    <i class="fas fa-home fa-2x mb-2"></i>
                    <h4><?php echo getKKCount(); ?></h4>
                    <p>Kartu Keluarga</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="row">
        <div class="col-12">
            <div class="card">
            <div class="d-flex justify-content-between mb-3">
        <h2>Data Warga</h2>
        <a href="tambahData.php" class="btn btn-primary">Tambah Data</a>
    </div>

                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-table me-2"></i>Data Penduduk</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Agama</th>
                                    <th>Alamat</th>
                                    <th>Kelurahan</th>
                                    <th>Kecamatan</th>
                                    <th>Kabupaten/Kota</th>
                                    <th>Usia</th>
                                    <th>Pendidikan</th>
                                    <th>Pekerjaan</th>
                                    <th>Status Perkawinan</th>
                                    <th>Nomor KK</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
if (empty($users)) {
    echo '<tr><td colspan="15" class="text-center text-muted">Tidak ada data ditemukan</td></tr>';
} else {
    $no = 1;
    foreach ($users as $user) {
        echo '<tr>';
        echo '<td>' . $no++ . '</td>';
        echo '<td><strong>' . htmlspecialchars($user['NIK']) . '</strong></td>';
        echo '<td>' . htmlspecialchars($user['Nama']) . '</td>';
        echo '<td><span class="badge bg-' . ($user['Jenis_Kelamin'] == 'Laki-laki' ? 'primary' : 'danger') . '">' . ($user['Jenis_Kelamin'] == 'Laki-laki' ? 'Laki-laki' : 'Perempuan') . '</span></td>';
        echo '<td>' . htmlspecialchars($user['Agama']) . '</td>';
        echo '<td>' . htmlspecialchars($user['Alamat']) . '</td>';
        echo '<td>' . htmlspecialchars($user['Kelurahan']) . '</td>';
        echo '<td>' . htmlspecialchars($user['Kecamatan']) . '</td>';
        echo '<td>' . htmlspecialchars($user['Kabupaten_Kota']) . '</td>';
        echo '<td><span class="badge bg-info">' . $user['Usia'] . ' tahun</span></td>';
        echo '<td>' . htmlspecialchars($user['Pendidikan']) . '</td>';
        echo '<td>' . htmlspecialchars($user['Pekerjaan']) . '</td>';
        echo '<td><span class="badge bg-' . getStatusColor($user['Status_Perkawinan']) . '">' . htmlspecialchars($user['Status_Perkawinan']) . '</span></td>';
        echo '<td><strong>' . htmlspecialchars($user['Nomor_KK']) . '</strong></td>';
        
        // Kolom Aksi
        echo '<td>
              
                <a href="editData.php?id=' . urlencode($user['NIK']) . '" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fas fa-edit"></i></a>
                <a href="hapusData.php?id=' . urlencode($user['NIK']) . '" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm(\'Yakin mau hapus data ini?\');"><i class="fas fa-trash"></i></a>
              </td>';
        
        echo '</tr>';
    }
}
?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
