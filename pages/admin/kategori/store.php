<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
require_once '../../../includes/config.php';

$nama      = trim($_POST['nama']      ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');

if (empty($nama)) {
    header('Location: index.php?error=Nama+kategori+wajib+diisi'); exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO kategori (nama, deskripsi) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, 'ss', $nama, $deskripsi);

if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php?success=Kategori+berhasil+ditambahkan');
} else {
    header('Location: index.php?error=Gagal+menyimpan+kategori');
}
exit;

