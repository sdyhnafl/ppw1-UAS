<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
require_once '../../../includes/config.php';

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: index.php?error=ID+tidak+valid'); exit;
}

// Cek apakah kategori masih dipakai paket
$cek = mysqli_prepare($conn, "SELECT COUNT(*) FROM paket_ujian WHERE kategori_id = ?");
mysqli_stmt_bind_param($cek, 'i', $id);
mysqli_stmt_execute($cek);
mysqli_stmt_bind_result($cek, $jumlah);
mysqli_stmt_fetch($cek);
mysqli_stmt_close($cek);

if ($jumlah > 0) {
    header('Location: index.php?error=Kategori+masih+digunakan+oleh+paket+ujian'); exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM kategori WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php?success=Kategori+berhasil+dihapus');
} else {
    header('Location: index.php?error=Gagal+menghapus+kategori');
}
exit;

