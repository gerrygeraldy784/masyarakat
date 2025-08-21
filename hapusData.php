<?php
require 'koneksi.php';
$conn = getConnection();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM warga WHERE NIK='$id'");
}

header("Location: admin.php");
exit;
