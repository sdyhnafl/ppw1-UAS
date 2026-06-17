<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
require_once '../../../includes/config.php';

$id       = (int)($_GET['id']       ?? 0);
$paket_id = (int)($_GET['paket_id'] ?? 0);

if (!$id) { header('Location: index.php?error=ID+tidak+valid'); exit; }

$stmt = mysqli_prepare($conn, "DELETE FROM soal WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?paket_id=$paket_id&success=Soal+berhasil+dihapus");
} else {
    header("Location: index.php?paket_id=$paket_id&error=Gagal+menghapus+soal");
}
exit;

