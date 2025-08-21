<?php
require 'koneksi.php';
$conn = getConnection();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM warga WHERE NIK='$id'");
$data = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE warga SET Nama=?, Jenis_Kelamin=?, Agama=?, Alamat=?, Kelurahan=?, Kecamatan=?, Kabupaten_Kota=?, Usia=?, Pendidikan=?, Pekerjaan=?, Status_Perkawinan=?, Nomor_KK=? WHERE NIK=?");
    $stmt->bind_param("sssssssssssss", $_POST['Nama'], $_POST['Jenis_Kelamin'], $_POST['Agama'], $_POST['Alamat'], $_POST['Kelurahan'], $_POST['Kecamatan'], $_POST['Kabupaten_Kota'], $_POST['Usia'], $_POST['Pendidikan'], $_POST['Pekerjaan'], $_POST['Status_Perkawinan'], $_POST['Nomor_KK'], $id);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2>Edit Data Warga</h2>
        <form method="POST">
            <div class="form-group">
                <label for="Nama">Nama</label>
                <input type="text" id="Nama" name="Nama" value="<?= htmlspecialchars($data['Nama']) ?>" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="Jenis_Kelamin">Jenis Kelamin</label>
                <select id="Jenis_Kelamin" name="Jenis_Kelamin" class="form-control">
                    <option value="Laki-laki" <?= $data['Jenis_Kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= $data['Jenis_Kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="Agama">Agama</label>
                <input type="text" id="Agama" name="Agama" value="<?= htmlspecialchars($data['Agama']) ?>" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="Alamat">Alamat</label>
                <input type="text" id="Alamat" name="Alamat" value="<?= htmlspecialchars($data['Alamat']) ?>" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="Kelurahan">Kelurahan</label>
                <input type="text" id="Kelurahan" name="Kelurahan" value="<?= htmlspecialchars($data['Kelurahan']) ?>" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="Kecamatan">Kecamatan</label>
                <input type="text" id="Kecamatan" name="Kecamatan" value="<?= htmlspecialchars($data['Kecamatan']) ?>" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="Kabupaten_Kota">Kabupaten/Kota</label>
                <input type="text" id="Kabupaten_Kota" name="Kabupaten_Kota" value="<?= htmlspecialchars($data['Kabupaten_Kota']) ?>" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="Usia">Usia</label>
                <input type="number" id="Usia" name="Usia" value="<?= htmlspecialchars($data['Usia']) ?>" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="Pendidikan">Pendidikan</label>
                <input type="text" id="Pendidikan" name="Pendidikan" value="<?= htmlspecialchars($data['Pendidikan']) ?>" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="Pekerjaan">Pekerjaan</label>
                <input type="text" id="Pekerjaan" name="Pekerjaan" value="<?= htmlspecialchars($data['Pekerjaan']) ?>" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="Status_Perkawinan">Status Perkawinan</label>
                <input type="text" id="Status_Perkawinan" name="Status_Perkawinan" value="<?= htmlspecialchars($data['Status_Perkawinan']) ?>" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="Nomor_KK">Nomor KK</label>
                <input type="text" id="Nomor_KK" name="Nomor_KK" value="<?= htmlspecialchars($data['Nomor_KK']) ?>" class="form-control">
            </div>
            
            <div class="buttons-container">
                <a href="admin.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</body>
</h
