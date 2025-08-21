<?php
session_start();

// Koneksi database
function getConnection() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "masyarakat";
    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);
    return $conn;
}

$conn = getConnection();

// Proses update admin
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $new_password = $_POST['password'];

   if (!empty($new_password)) {
    // Ambil password lama dari DB
    $stmt = $conn->prepare("SELECT password FROM admin_login WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    // Cek apakah password baru sama dengan password lama
    if ($new_password === $admin['password']) {
        $error = "Password baru tidak boleh sama dengan password sebelumnya!";
    } else {
        $stmt = $conn->prepare("UPDATE admin_login SET username=?, password=? WHERE id=?");
        $stmt->bind_param("ssi", $username, $new_password, $id);

        if ($stmt->execute()) {
            $success = "Data admin berhasil diperbarui!";
        } else {
            $error = "Gagal update admin: " . $conn->error;
        }
    }
    } else {
        // Kalau password kosong → hanya update username
        $stmt = $conn->prepare("UPDATE admin_login SET username=? WHERE id=?");
        $stmt->bind_param("si", $username, $id);

        if ($stmt->execute()) {
            $success = "Data admin berhasil diperbarui!";
        } else {
            $error = "Gagal update admin: " . $conn->error;
        }
    }
}

// Ambil semua admin untuk ditampilkan
$result = $conn->query("SELECT * FROM admin_login ORDER BY id ASC");
$admins = $result->fetch_all(MYSQLI_ASSOC);
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setting Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            --hover-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--primary-gradient);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background particles */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            animation: backgroundMove 15s ease-in-out infinite alternate;
            z-index: -1;
        }

        @keyframes backgroundMove {
            0% { opacity: 0.3; transform: translateX(0) translateY(0); }
            100% { opacity: 0.6; transform: translateX(50px) translateY(-30px); }
        }

        /* Header styling matching dashboard */
        .header-container {
            background: var(--primary-gradient);
            padding: 2rem 0;
            margin-bottom: 2rem;
            position: relative;
        }

        .header-buttons {
            position: absolute;
            top: 1rem;
            right: 1rem;
            display: flex;
            gap: 0.5rem;
        }

        .page-title {
            text-align: center;
            color: white;
            margin: 0;
            font-size: 2.5rem;
            font-weight: 600;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            animation: titleSlide 1s ease-out;
        }

        .page-subtitle {
            text-align: center;
            color: rgba(255, 255, 255, 0.9);
            margin: 0.5rem 0 0 0;
            font-size: 1.1rem;
            animation: titleSlide 1s ease-out 0.2s both;
        }

        @keyframes titleSlide {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Container styling */
        .main-container {
            animation: containerSlide 0.8s ease-out 0.4s both;
        }

        @keyframes containerSlide {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Card styling matching dashboard */
        .card {
            box-shadow: var(--shadow);
            border: none;
            border-radius: 15px;
            background: white;
            transition: all 0.3s ease;
            animation: cardFadeIn 0.6s ease-out forwards;
            opacity: 0;
        }

        .card:hover {
            box-shadow: var(--hover-shadow);
            transform: translateY(-5px);
        }

        @keyframes cardFadeIn {
            to {
                opacity: 1;
            }
        }

        /* Alert styling */
        .alert {
            border: none;
            border-radius: 10px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            animation: alertSlide 0.5s ease-out;
            box-shadow: var(--shadow);
        }

        .alert-success {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            color: white;
        }

        @keyframes alertSlide {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Table styling matching dashboard */
        .table th {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            animation: rowFadeIn 0.6s ease-out forwards;
            opacity: 0;
        }

        .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
        .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
        .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
        .table tbody tr:nth-child(4) { animation-delay: 0.4s; }
        .table tbody tr:nth-child(5) { animation-delay: 0.5s; }

        @keyframes rowFadeIn {
            to {
                opacity: 1;
            }
        }

        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.1);
            transform: translateX(5px);
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
        }

        /* Button styling matching dashboard */
        .btn {
            border-radius: 25px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-warning {
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
            border: none;
            color: white;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #dd6b20 0%, #c05621 100%);
            transform: translateY(-2px);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            border: none;
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #e53e3e 0%, #c53030 100%);
            transform: translateY(-2px);
            color: white;
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #667eea 100%);
            transform: translateY(-2px);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #718096 0%, #4a5568 100%);
            border: none;
            color: white;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
            transform: translateY(-2px);
            color: white;
        }

        .btn-sm {
            padding: 0.4rem 1.2rem;
            font-size: 0.9rem;
        }

        /* Modal styling */
        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: modalSlide 0.3s ease-out;
        }

        @keyframes modalSlide {
            from {
                opacity: 0;
                transform: scale(0.8) translateY(-50px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .modal-header {
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 15px 15px 0 0;
            padding: 1.5rem;
        }

        .modal-title {
            font-weight: 600;
            font-size: 1.25rem;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            border: none;
            padding: 1rem 2rem 2rem;
        }

        /* Form styling */
        .form-control {
            border-radius: 25px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 0.75rem;
        }

        /* Icon animations */
        .fas {
            transition: transform 0.3s ease;
        }

        .btn:hover .fas {
            transform: scale(1.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-buttons {
                position: relative;
                top: auto;
                right: auto;
                justify-content: center;
                margin-top: 1rem;
            }
            
            .page-title {
                font-size: 1.8rem;
            }
            
            .table-responsive {
                font-size: 0.9rem;
            }
            
            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }
        }

        /* Loading animation */
        .loading {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
            margin-right: 0.5rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Ripple effect */
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-container">
        <div class="header-buttons">
            <a href="admin.php" class="btn btn-warning">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
            <a href="logout.php" class="btn btn-danger">
                <i class="fas fa-sign-out-alt me-1"></i>
                Logout
            </a>
        </div>
        <h1 class="page-title">
            <i class="fas fa-cogs me-2"></i>Pengaturan Admin
        </h1>
        <p class="page-subtitle">Kelola akun administrator sistem</p>
    </div>

    <div class="container main-container">
      
    <!-- Alert -->
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

        <!-- Main Card -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-transparent">
                        <h5 class="mb-0">
                            <i class="fas fa-user-cog me-2"></i>
                            Daftar Administrator
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-hashtag me-2"></i>No</th>
                                        <th><i class="fas fa-user me-2"></i>Username</th>
                        
                                        <th><i class="fas fa-cog me-2"></i>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                 <?php $no=1; foreach ($admins as $admin): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($admin['username']) ?></td>
                    <td>
                        <!-- Tombol Edit -->
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $admin['id'] ?>">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Modal Edit Admin -->
<?php foreach ($admins as $admin): ?>
<div class="modal fade" id="editModal<?= $admin['id'] ?>" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Admin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
            <input type="hidden" name="id" value="<?= $admin['id'] ?>">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($admin['username']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password (kosongkan jika tidak diganti)</label>
                <input type="password" name="password" class="form-control">
            </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>
<?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Ripple effect for buttons
        function addRipple(event) {
            const button = event.currentTarget;
            const rect = button.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(rect.width, rect.height);
            const x = event.clientX - rect.left - size / 2;
            const y = event.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                background: rgba(255, 255, 255, 0.4);
                border-radius: 50%;
                transform: scale(0);
                animation: ripple 0.6s linear;
                pointer-events: none;
            `;
            
            button.style.position = 'relative';
            button.style.overflow = 'hidden';
            button.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        }
        
        // Loading animation for submit buttons
        function showLoading(button) {
            const originalContent = button.innerHTML;
            button.innerHTML = '<span class="loading"></span>Menyimpan...';
            button.disabled = true;
            
            // Simulate processing time
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check me-2"></i>Tersimpan!';
                button.classList.remove('btn-primary');
                button.classList.add('btn-success');
                
                setTimeout(() => {
                    button.innerHTML = originalContent;
                    button.disabled = false;
                    button.classList.remove('btn-success');
                    button.classList.add('btn-primary');
                    
                    // Show success alert
                    document.getElementById('successAlert').classList.remove('d-none');
                    setTimeout(() => {
                        document.getElementById('successAlert').classList.add('d-none');
                    }, 4000);
                    
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(button.closest('.modal'));
                    modal.hide();
                }, 1000);
            }, 2000);
        }
        
        // Initialize animations on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Stagger card animations
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${0.6 + (index * 0.1)}s`;
            });
            
            // Demo alert (remove in production)
            setTimeout(() => {
                if (Math.random() > 0.7) {
                    document.getElementById('successAlert').classList.remove('d-none');
                    setTimeout(() => {
                        document.getElementById('successAlert').classList.add('d-none');
                    }, 5000);
                }
            }, 2000);
        });
        
        // Enhanced hover effects for table rows
        document.querySelectorAll('.table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(8px)';
                this.style.backgroundColor = 'rgba(102, 126, 234, 0.08)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
                this.style.backgroundColor = 'transparent';
            });
        });
    </script>
</body>
</html>