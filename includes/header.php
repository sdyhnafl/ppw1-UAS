<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Deteksi halaman aktif untuk nav highlight
$current = basename($_SERVER['PHP_SELF']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$is_logged = isset($_SESSION['user_id']);

// Hitung depth path untuk BASE_URL relatif
$depth = substr_count(str_replace($_SERVER['DOCUMENT_ROOT'], '', __DIR__), '/');
$base  = str_repeat('../', max(0, $depth - 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — SoalKu' : 'SoalKu' ?></title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-glass sticky-top">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand" href="<?= $base ?>index.php">
      Soal<span>Ku</span>
    </a>

    <!-- Toggler mobile -->
    <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">

      <!-- Nav kiri -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= $current === 'index.php' ? 'active' : '' ?>"
             href="<?= $base ?>index.php">Beranda</a>
        </li>

        <?php if ($is_logged && !$is_admin): ?>
        <li class="nav-item">
          <a class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>"
             href="<?= $base ?>pages/user/dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current === 'riwayat.php' ? 'active' : '' ?>"
             href="<?= $base ?>pages/user/riwayat.php">Riwayat</a>
        </li>
        <?php endif; ?>

        <?php if ($is_admin): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            Admin
          </a>
          <ul class="dropdown-menu border-0 shadow-sm" style="border-radius:12px;">
            <li><a class="dropdown-item" href="<?= $base ?>pages/admin/dashboard.php">Dashboard</a></li>
            <li><a class="dropdown-item" href="<?= $base ?>pages/admin/kategori/index.php">Kategori</a></li>
            <li><a class="dropdown-item" href="<?= $base ?>pages/admin/paket/index.php">Paket Ujian</a></li>
            <li><a class="dropdown-item" href="<?= $base ?>pages/admin/soal/index.php">Bank Soal</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= $base ?>pages/admin/hasil/index.php">Hasil Ujian</a></li>
          </ul>
        </li>
        <?php endif; ?>
      </ul>

      <!-- Nav kanan -->
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-2">
        <?php if ($is_logged): ?>
          <li class="nav-item">
            <span class="nav-link text-muted">
              <i class="bi bi-person-circle"></i>
              <?= htmlspecialchars($_SESSION['nama'] ?? '') ?>
              <span class="badge-glass ms-1"><?= htmlspecialchars($_SESSION['role'] ?? '') ?></span>
            </span>
          </li>
          <li class="nav-item">
            <a href="<?= $base ?>logout.php" class="btn btn-danger-glass btn-sm hover-lift px-3">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a href="<?= $base ?>login.php" class="btn btn-light-custom btn-sm hover-lift px-3">
              <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= $base ?>register.php" class="btn btn-primary-glass btn-sm hover-lift px-3">
              <i class="bi bi-person-plus"></i> Daftar
            </a>
          </li>
        <?php endif; ?>
      </ul>

    </div>
  </div>
</nav>