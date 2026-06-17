<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../../login.php'); exit;
}
$page_title = 'Riwayat Ujian';
$base = '../../';
require_once '../../includes/config.php';
require_once '../../includes/header.php';

$user_id = $_SESSION['user_id'];

// Filter
$filter_paket = (int)($_GET['paket_id'] ?? 0);
$where = $filter_paket ? "AND h.paket_id = $filter_paket" : '';

// Pagination
$per_page    = 8;
$page        = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($page - 1) * $per_page;
$total_row   = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM hasil_ujian h
     WHERE h.user_id = $user_id $where"))[0];
$total_pages = ceil($total_row / $per_page);

$sql = "SELECT h.*, p.judul AS judul_paket, k.nama AS nama_kategori
        FROM hasil_ujian h
        JOIN paket_ujian p  ON h.paket_id   = p.id
        LEFT JOIN kategori k ON p.kategori_id = k.id
        WHERE h.user_id = $user_id $where
        ORDER BY h.dikerjakan_at DESC
        LIMIT $per_page OFFSET $offset";
$riwayat = mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);

$pakets = mysqli_fetch_all(mysqli_query($conn,
    "SELECT DISTINCT p.id, p.judul
     FROM paket_ujian p
     JOIN hasil_ujian h ON h.paket_id = p.id
     WHERE h.user_id = $user_id
     ORDER BY p.judul"), MYSQLI_ASSOC);
?>

<div class="page-wrapper">
<div class="container">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-700 mb-1" style="color:var(--text-dark);">Riwayat Ujian</h4>
      <p class="text-mid mb-0" style="font-size:0.875rem;"><?= $total_row ?> record</p>
    </div>
    <a href="dashboard.php" class="btn btn-primary-glass btn-sm">
      <i class="bi bi-grid me-1"></i> Dashboard
    </a>
  </div>

  <!-- Filter -->
  <?php if (!empty($pakets)): ?>
  <div class="glass-card p-3 mb-4">
    <form method="GET">
      <div class="row g-2 align-items-center">
        <div class="col-12 col-md-5">
          <select name="paket_id" class="form-control form-control-glass"
                  onchange="this.form.submit()">
            <option value="">-- Semua Paket --</option>
            <?php foreach ($pakets as $p): ?>
            <option value="<?= $p['id'] ?>" <?= $p['id'] == $filter_paket ? 'selected' : '' ?>>
              <?= htmlspecialchars($p['judul']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php if ($filter_paket): ?>
        <div class="col-auto">
          <a href="riwayat.php" class="btn btn-danger-glass btn-sm">
            <i class="bi bi-x-lg"></i> Reset
          </a>
        </div>
        <?php endif; ?>
      </div>
    </form>
  </div>
  <?php endif; ?>

  <!-- List riwayat -->
  <?php if (empty($riwayat)): ?>
    <div class="glass-card p-5 text-center">
      <i class="bi bi-clock-history" style="font-size:3rem;color:var(--text-light);"></i>
      <p class="text-mid mt-3">Belum ada riwayat ujian.</p>
      <a href="dashboard.php" class="btn btn-accent-glass btn-sm">Mulai Ujian</a>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($riwayat as $r):
        $pct   = $r['skor_maks'] > 0
               ? round($r['skor'] / $r['skor_maks'] * 100) : 0;
        $lulus = $pct >= 75;
        $color = $pct >= 75 ? 'var(--accent-dark)'
               : ($pct >= 50 ? 'var(--warning)' : 'var(--danger)');
      ?>
      <div class="col-12 col-md-6">
        <div class="glass-card p-4">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
              <div class="fw-600" style="font-size:0.9rem;color:var(--text-dark);">
                <?= htmlspecialchars($r['judul_paket']) ?>
              </div>
              <?php if ($r['nama_kategori']): ?>
              <span class="badge-mint mt-1" style="font-size:0.72rem;">
                <?= htmlspecialchars($r['nama_kategori']) ?>
              </span>
              <?php endif; ?>
            </div>
            <div class="fw-700" style="font-size:1.5rem;color:<?= $color ?>;">
              <?= $pct ?>%
            </div>
          </div>

          <div class="progress mb-2" style="height:5px;border-radius:10px;">
            <div class="progress-bar"
                 style="width:<?= $pct ?>%;background:<?= $color ?>;border-radius:10px;"></div>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <div style="font-size:0.78rem;color:var(--text-light);">
              <?= $r['skor'] ?>/<?= $r['skor_maks'] ?> poin
              &nbsp;·&nbsp;
              <?= date('d M Y H:i', strtotime($r['dikerjakan_at'])) ?>
            </div>
            <div class="d-flex gap-2 align-items-center">
              <?php if ($lulus): ?>
                <span class="badge-mint" style="font-size:0.72rem;">Lulus</span>
              <?php else: ?>
                <span style="background:rgba(224,122,122,0.15);color:var(--danger);
                             border:1px solid rgba(224,122,122,0.3);border-radius:20px;
                             padding:0.2rem 0.6rem;font-size:0.72rem;font-weight:600;">
                  Belum
                </span>
              <?php endif; ?>
              <a href="hasil.php?id=<?= $r['id'] ?>"
                 class="btn btn-primary-glass btn-sm">
                <i class="bi bi-eye"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="d-flex justify-content-center mt-4">
      <nav><ul class="pagination mb-0" style="gap:6px;">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <li class="page-item">
          <a class="page-link"
             href="?page=<?= $i ?>&paket_id=<?= $filter_paket ?>"
             style="background:<?= $i===$page?'var(--primary)':'rgba(255,255,255,0.5)' ?>;
                    color:<?= $i===$page?'#fff':'var(--text-mid)' ?>;
                    border:1px solid var(--glass-border);border-radius:8px;">
            <?= $i ?>
          </a>
        </li>
        <?php endfor; ?>
      </ul></nav>
    </div>
    <?php endif; ?>
  <?php endif; ?>

</div>
</div>

<?php require_once '../../includes/footer.php'; ?>