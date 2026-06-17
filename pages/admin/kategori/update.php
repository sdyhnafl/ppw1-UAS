<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
require_once '../../../includes/config.php';

$id        = (int)($_POST['id']        ?? 0);
$nama      = trim($_POST['nama']       ?? '');
$deskripsi = trim($_POST['deskripsi']  ?? '');

if (!$id || empty($nama)) {
    header('Location: index.php?error=Data+tidak+valid'); exit;
}

$stmt = mysqli_prepare($conn, "UPDATE kategori SET nama=?, deskripsi=? WHERE id=?");
mysqli_stmt_bind_param($stmt, 'ssi', $nama, $deskripsi, $id);

if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php?success=Kategori+berhasil+diupdate');
} else {
    header('Location: index.php?error=Gagal+mengupdate+kategori');
}
exit;

