<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect jika bukan admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ' . (isset($base) ? $base : '') . 'login.php');
    exit;
}

$current = basename($_SERVER['PHP_SELF']);
if (!isset($base)) { $base = ''; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — Admin SoalKu' : 'Admin SoalKu' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="dashboard-layout">
  
  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header d-flex justify-content-between align-items-center">
      <a class="navbar-brand text-decoration-none" href="<?= $base ?>index.php">
        Soal<span>Ku</span> <small class="text-mid" style="font-size:0.7rem;vertical-align:top;">ADMIN</small>
      </a>
      <button class="btn btn-sm d-lg-none" id="closeSidebar">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
    
    <div class="sidebar-menu">
      <div class="text-uppercase fw-800 text-light mb-3 ms-3" style="font-size:0.7rem;letter-spacing:1px;">Menu Utama</div>
      <a href="<?= $base ?>pages/admin/dashboard.php" class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>">
        <i class="bi bi-grid-1x2"></i> Dashboard
      </a>
      <a href="<?= $base ?>pages/admin/kategori/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'kategori') !== false ? 'active' : '' ?>">
        <i class="bi bi-tags"></i> Kategori
      </a>
      <a href="<?= $base ?>pages/admin/paket/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'paket') !== false ? 'active' : '' ?>">
        <i class="bi bi-collection"></i> Paket Ujian
      </a>
      <a href="<?= $base ?>pages/admin/soal/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'soal') !== false ? 'active' : '' ?>">
        <i class="bi bi-journal-text"></i> Bank Soal
      </a>
      
      <div class="text-uppercase fw-800 text-light mb-3 ms-3 mt-4" style="font-size:0.7rem;letter-spacing:1px;">Laporan</div>
      <a href="<?= $base ?>pages/admin/hasil/index.php" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'hasil') !== false ? 'active' : '' ?>">
        <i class="bi bi-bar-chart-steps"></i> Hasil Ujian
      </a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    
    <!-- Topbar -->
    <header class="topbar">
      <button class="btn btn-light-custom d-lg-none me-auto" id="openSidebar">
        <i class="bi bi-list"></i>
      </button>
      
      <div class="d-flex align-items-center gap-3">
        <div class="text-end d-none d-sm-block">
          <div class="fw-700 text-dark" style="font-size:0.9rem;"><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?></div>
          <div class="text-mid" style="font-size:0.75rem;">Administrator</div>
        </div>
        <div class="dropdown">
          <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:var(--primary-light);color:var(--primary);">
              <i class="bi bi-person-fill"></i>
            </div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:12px;">
            <li><a class="dropdown-item" href="<?= $base ?>index.php"><i class="bi bi-house me-2"></i>Ke Halaman Utama</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?= $base ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Content Wrapper (ditutup di footer) -->
    <div class="content-wrapper">
