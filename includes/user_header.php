<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect jika bukan user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ' . (isset($base) ? $base : '') . 'login.php');
    exit;
}

$current = basename($_SERVER['PHP_SELF']);
if (!isset($base)) { $base = ''; }

// Cek apakah halaman ujian (hilangkan sidebar jika ujian)
$is_ujian = strpos($_SERVER['REQUEST_URI'], 'ujian.php') !== false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — SoalKu' : 'SoalKu' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php if (!$is_ujian): ?>
<div class="dashboard-layout">
  
  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header d-flex justify-content-between align-items-center">
      <a class="navbar-brand text-decoration-none" href="<?= $base ?>index.php">
        Soal<span>Ku</span>
      </a>
      <button class="btn btn-sm d-lg-none" id="closeSidebar">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
    
    <div class="sidebar-menu">
      <div class="text-uppercase fw-800 text-light mb-3 ms-3" style="font-size:0.7rem;letter-spacing:1px;">Navigasi</div>
      <a href="<?= $base ?>pages/user/dashboard.php" class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>">
        <i class="bi bi-grid"></i> Dashboard
      </a>
      <a href="<?= $base ?>pages/user/riwayat.php" class="nav-link <?= $current === 'riwayat.php' || strpos($_SERVER['REQUEST_URI'], 'hasil') !== false ? 'active' : '' ?>">
        <i class="bi bi-clock-history"></i> Riwayat Ujian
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
          <div class="fw-700 text-dark" style="font-size:0.9rem;"><?= htmlspecialchars($_SESSION['nama'] ?? 'Siswa') ?></div>
          <div class="text-mid" style="font-size:0.75rem;">Siswa</div>
        </div>
        <div class="dropdown">
          <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:var(--accent-light);color:var(--accent-dark);">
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

    <!-- Content Wrapper -->
    <div class="content-wrapper">
<?php else: ?>
    <!-- Mode Ujian (Tanpa Sidebar/Topbar) -->
    <div class="p-3">
<?php endif; ?>
