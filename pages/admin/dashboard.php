<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php'); exit;
}
$page_title = 'Dashboard Admin';
$base = '../../';
require_once '../../includes/config.php';
require_once '../../includes/header.php';

// Statistik
$total_paket    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM paket_ujian"))[0];
$total_soal     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM soal"))[0];
$total_user     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='user'"))[0];
$total_hasil    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM hasil_ujian"))[0];

// 5 hasil ujian terbaru
$sql_recent = "SELECT h.*, u.nama AS nama_user, p.judul AS judul_paket
               FROM hasil_ujian h
               JOIN users u       ON h.user_id  = u.id
               JOIN paket_ujian p ON h.paket_id = p.id
               ORDER BY h.dikerjakan_at DESC LIMIT 5";
$recent = mysqli_fetch_all(mysqli_query($conn, $sql_recent), MYSQLI_ASSOC);
?>

<div class="page-wrapper">
<div class="container">

  <!-- Page title -->
  <div class="d-flex justify-content-between align-items-center mb-4 fade-in">
    <div>
      <h4 class="fw-800 mb-1" style="color:var(--text-dark); letter-spacing:-0.5px;">Dashboard Admin</h4>
      <p class="text-mid mb-0" style="font-size:0.95rem;">
        Selamat datang, <?= htmlspecialchars($_SESSION['nama'] ?? '') ?>
      </p>
    </div>
    <span class="badge-mint shadow-sm"><i class="bi bi-shield-check"></i> Administrator</span>
  </div>

  <!-- Stat cards -->
  <div class="row g-4 mb-5 fade-in delay-1">
    <?php
    $stats = [
      ['bi-collection',    'var(--primary-dark)', 'Paket Ujian',   $total_paket,  'pages/admin/paket/index.php'],
      ['bi-question-circle','var(--accent-dark)', 'Total Soal',    $total_soal,   'pages/admin/soal/index.php'],
      ['bi-people',        'var(--primary-dark)', 'Pengguna',      $total_user,   '#'],
      ['bi-bar-chart',     'var(--accent-dark)',  'Ujian Selesai', $total_hasil,  'pages/admin/hasil/index.php'],
    ];
    foreach ($stats as $s): ?>
    <div class="col-6 col-lg-3">
      <a href="<?= $base . $s[4] ?>" class="text-decoration-none">
        <div class="clean-card p-4 h-100 hover-lift">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <p class="text-mid mb-1" style="font-size:0.8rem;"><?= $s[2] ?></p>
              <h3 class="fw-700 mb-0" style="color:<?= $s[1] ?>;"><?= $s[3] ?></h3>
            </div>
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:48px;height:48px;background:var(--surface-hover); border:1px solid rgba(0,0,0,0.03);">
              <i class="bi <?= $s[0] ?>" style="color:<?= $s[1] ?>;font-size:1.2rem;"></i>
            </div>
          </div>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="row g-4 fade-in delay-2">

    <!-- Quick links -->
    <div class="col-12 col-lg-4">
      <div class="clean-card p-4 h-100">
        <h6 class="fw-800 mb-4" style="color:var(--text-dark);">
          <i class="bi bi-grid me-2" style="color:var(--primary);"></i>Menu Cepat
        </h6>
        <?php
        $menus = [
          ['bi-tag',          'Kelola Kategori',  $base.'pages/admin/kategori/index.php',  'badge-glass'],
          ['bi-collection',   'Kelola Paket',     $base.'pages/admin/paket/index.php',     'badge-mint'],
          ['bi-question-lg',  'Kelola Soal',      $base.'pages/admin/soal/index.php',      'badge-glass'],
          ['bi-bar-chart',    'Lihat Hasil',      $base.'pages/admin/hasil/index.php',     'badge-mint'],
        ];
        foreach ($menus as $m): ?>
        <a href="<?= $m[2] ?>" class="text-decoration-none">
          <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-2"
               style="background:var(--surface-hover); border:1px solid rgba(0,0,0,0.03); transition:all 0.2s;"
               onmouseenter="this.style.background='var(--surface)'; this.style.transform='translateX(4px)';"
               onmouseleave="this.style.background='var(--surface-hover)'; this.style.transform='translateX(0)';">
            <i class="bi <?= $m[0] ?>" style="color:var(--primary-dark);font-size:1.1rem;"></i>
            <span class="fw-600" style="font-size:0.9rem;color:var(--text-dark);"><?= $m[1] ?></span>
            <i class="bi bi-chevron-right ms-auto" style="color:var(--text-light);font-size:0.8rem;"></i>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Hasil ujian terbaru -->
    <div class="col-12 col-lg-8">
      <div class="clean-card p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h6 class="fw-800 mb-0" style="color:var(--text-dark);">
            <i class="bi bi-clock-history me-2" style="color:var(--accent);"></i>Hasil Ujian Terbaru
          </h6>
          <a href="<?= $base ?>pages/admin/hasil/index.php" class="badge-glass text-decoration-none"
             style="font-size:0.75rem;">Lihat semua</a>
        </div>

        <?php if (empty($recent)): ?>
          <div class="text-center py-4">
            <i class="bi bi-inbox" style="font-size:2rem;color:var(--text-light);"></i>
            <p class="text-mid mt-2 mb-0" style="font-size:0.875rem;">Belum ada hasil ujian.</p>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-glass mb-0">
              <thead>
                <tr>
                  <th>Pengguna</th>
                  <th>Paket</th>
                  <th>Skor</th>
                  <th>Waktu</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recent as $r):
                  $pct = $r['skor_maks'] > 0
                       ? round($r['skor'] / $r['skor_maks'] * 100) : 0;
                  $color = $pct >= 75 ? 'var(--accent-dark)'
                         : ($pct >= 50 ? 'var(--warning)' : 'var(--danger)');
                ?>
                <tr>
                  <td>
                    <span class="fw-600" style="font-size:0.875rem;">
                      <?= htmlspecialchars($r['nama_user']) ?>
                    </span>
                  </td>
                  <td style="font-size:0.875rem;color:var(--text-mid);">
                    <?= htmlspecialchars($r['judul_paket']) ?>
                  </td>
                  <td>
                    <span class="fw-700" style="color:<?= $color ?>;font-size:0.875rem;">
                      <?= $r['skor'] ?>/<?= $r['skor_maks'] ?>
                      <small>(<?= $pct ?>%)</small>
                    </span>
                  </td>
                  <td style="font-size:0.8rem;color:var(--text-light);">
                    <?= date('d M Y H:i', strtotime($r['dikerjakan_at'])) ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>
</div>

<?php require_once '../../includes/footer.php'; ?>