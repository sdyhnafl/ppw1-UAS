<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
$page_title = 'Hasil Ujian';
$base = '../../../';
require_once '../../../includes/config.php';
require_once '../../../includes/header.php';

// Filter
$filter_paket = (int)($_GET['paket_id'] ?? 0);
$filter_user  = trim($_GET['search']    ?? '');

$where_parts = [];
if ($filter_paket) $where_parts[] = "h.paket_id = $filter_paket";
if ($filter_user)  $where_parts[] = "u.nama LIKE '%" . mysqli_real_escape_string($conn, $filter_user) . "%'";
$where = $where_parts ? 'WHERE ' . implode(' AND ', $where_parts) : '';

// Pagination
$per_page    = 10;
$page        = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($page - 1) * $per_page;
$total_row   = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM hasil_ujian h
     JOIN users u       ON h.user_id  = u.id
     JOIN paket_ujian p ON h.paket_id = p.id
     $where"))[0];
$total_pages = ceil($total_row / $per_page);

$sql = "SELECT h.*,
               u.nama       AS nama_user,
               u.email      AS email_user,
               p.judul      AS judul_paket,
               k.nama       AS nama_kategori
        FROM hasil_ujian h
        JOIN users u        ON h.user_id   = u.id
        JOIN paket_ujian p  ON h.paket_id  = p.id
        LEFT JOIN kategori k ON p.kategori_id = k.id
        $where
        ORDER BY h.dikerjakan_at DESC
        LIMIT $per_page OFFSET $offset";
$hasil = mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);

// Dropdown paket untuk filter
$pakets = mysqli_fetch_all(mysqli_query($conn,
    "SELECT id, judul FROM paket_ujian ORDER BY judul"), MYSQLI_ASSOC);

// Ringkasan statistik
$avg_skor = mysqli_fetch_row(mysqli_query($conn,
    "SELECT ROUND(AVG(skor/skor_maks*100),1) FROM hasil_ujian WHERE skor_maks > 0"))[0] ?? 0;
$lulus = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM hasil_ujian WHERE skor_maks > 0 AND (skor/skor_maks) >= 0.75"))[0];
$tidak_lulus = $total_row - $lulus;
?>

<div class="page-wrapper">
<div class="container">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-700 mb-1" style="color:var(--text-dark);">Hasil Ujian</h4>
      <p class="text-mid mb-0" style="font-size:0.875rem;"><?= $total_row ?> record ditemukan</p>
    </div>
  </div>

  <!-- Ringkasan -->
  <div class="row g-3 mb-4">
    <?php
    $summaries = [
      ['bi-people',       'var(--primary-dark)', 'Total Peserta',  $total_row],
      ['bi-graph-up',     'var(--accent-dark)',  'Rata-rata Skor', $avg_skor.'%'],
      ['bi-check-circle', 'var(--accent-dark)',  'Lulus (≥75%)',   $lulus],
      ['bi-x-circle',     'var(--danger)',        'Belum Lulus',    $tidak_lulus],
    ];
    foreach ($summaries as $s): ?>
    <div class="col-6 col-lg-3">
      <div class="glass-card p-3 d-flex align-items-center gap-3">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:42px;height:42px;background:rgba(91,164,207,0.12);">
          <i class="bi <?= $s[0] ?>" style="color:<?= $s[1] ?>;font-size:1.1rem;"></i>
        </div>
        <div>
          <div class="fw-700" style="font-size:1.2rem;color:<?= $s[1] ?>;"><?= $s[3] ?></div>
          <div style="font-size:0.78rem;color:var(--text-light);"><?= $s[2] ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Filter -->
  <div class="glass-card p-3 mb-4">
    <form method="GET" action="index.php" id="formFilter">
      <div class="row g-2 align-items-center">

        <div class="col-12 col-md-5">
          <div class="input-group">
            <span class="input-group-text"
                  style="background:rgba(255,255,255,0.5);border:1px solid var(--glass-border);border-right:0;">
              <i class="bi bi-search" style="color:var(--text-light);"></i>
            </span>
            <input type="text" name="search" id="searchUser"
                   class="form-control form-control-glass" style="border-left:0;"
                   placeholder="Cari nama pengguna..."
                   value="<?= htmlspecialchars($filter_user) ?>">
          </div>
        </div>

        <div class="col-12 col-md-4">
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

        <div class="col-auto d-flex gap-2">
          <button type="submit" class="btn btn-primary-glass btn-sm">
            <i class="bi bi-funnel"></i> Filter
          </button>
          <?php if ($filter_paket || $filter_user): ?>
          <a href="index.php" class="btn btn-danger-glass btn-sm">
            <i class="bi bi-x-lg"></i> Reset
          </a>
          <?php endif; ?>
        </div>

      </div>
    </form>
  </div>

  <!-- Tabel -->
  <div class="glass-card p-4">
    <?php if (empty($hasil)): ?>
      <div class="text-center py-5">
        <i class="bi bi-bar-chart" style="font-size:2.5rem;color:var(--text-light);"></i>
        <p class="text-mid mt-3">Belum ada hasil ujian.</p>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-glass mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Pengguna</th>
              <th>Paket Ujian</th>
              <th>Skor</th>
              <th>Nilai</th>
              <th>Status</th>
              <th>Waktu</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($hasil as $i => $h):
              $pct   = $h['skor_maks'] > 0
                     ? round($h['skor'] / $h['skor_maks'] * 100) : 0;
              $lulus = $pct >= 75;
              $color = $pct >= 75 ? 'var(--accent-dark)'
                     : ($pct >= 50 ? 'var(--warning)' : 'var(--danger)');
            ?>
            <tr>
              <td style="color:var(--text-light);font-size:0.875rem;">
                <?= $offset + $i + 1 ?>
              </td>
              <td>
                <div class="fw-600" style="font-size:0.875rem;">
                  <?= htmlspecialchars($h['nama_user']) ?>
                </div>
                <div style="font-size:0.78rem;color:var(--text-light);">
                  <?= htmlspecialchars($h['email_user']) ?>
                </div>
              </td>
              <td>
                <div style="font-size:0.875rem;"><?= htmlspecialchars($h['judul_paket']) ?></div>
                <?php if ($h['nama_kategori']): ?>
                <span class="badge-mint" style="font-size:0.72rem;">
                  <?= htmlspecialchars($h['nama_kategori']) ?>
                </span>
                <?php endif; ?>
              </td>
              <td class="fw-700" style="color:<?= $color ?>;">
                <?= $h['skor'] ?>/<?= $h['skor_maks'] ?>
              </td>
              <td>
                <div class="fw-700" style="color:<?= $color ?>;font-size:0.875rem;">
                  <?= $pct ?>%
                </div>
                <div class="progress mt-1" style="height:4px;border-radius:10px;width:60px;">
                  <div class="progress-bar" style="width:<?= $pct ?>%;
                       background:<?= $color ?>;border-radius:10px;"></div>
                </div>
              </td>
              <td>
                <?php if ($lulus): ?>
                  <span class="badge-mint"><i class="bi bi-check-circle"></i> Lulus</span>
                <?php else: ?>
                  <span style="background:rgba(224,122,122,0.15);color:var(--danger);
                               border:1px solid rgba(224,122,122,0.3);border-radius:20px;
                               padding:0.3rem 0.8rem;font-size:0.75rem;font-weight:600;">
                    <i class="bi bi-x-circle"></i> Belum
                  </span>
                <?php endif; ?>
              </td>
              <td style="font-size:0.8rem;color:var(--text-light);white-space:nowrap;">
                <?= date('d M Y', strtotime($h['dikerjakan_at'])) ?><br>
                <span style="font-size:0.75rem;"><?= date('H:i', strtotime($h['dikerjakan_at'])) ?></span>
              </td>
              <td>
                <a href="detail.php?id=<?= $h['id'] ?>"
                   class="btn btn-primary-glass btn-sm" title="Lihat Detail">
                  <i class="bi bi-eye"></i>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if ($total_pages > 1): ?>
      <div class="d-flex justify-content-center mt-4">
        <nav><ul class="pagination mb-0" style="gap:6px;">
          <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <li class="page-item">
            <a class="page-link"
               href="?page=<?= $i ?>&paket_id=<?= $filter_paket ?>&search=<?= urlencode($filter_user) ?>"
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
</div>

<script>
// Live search dengan addEventListener
document.getElementById('searchUser').addEventListener('input', function () {
  clearTimeout(this._timer);
  this._timer = setTimeout(() => {
    document.getElementById('formFilter').submit();
  }, 600);
});
</script>

<?php require_once '../../../includes/footer.php'; ?>