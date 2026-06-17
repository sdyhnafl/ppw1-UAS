<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../../login.php'); exit;
}
$page_title = 'Dashboard';
$base = '../../';
require_once '../../includes/config.php';
require_once '../../includes/header.php';

$user_id = $_SESSION['user_id'];

// Statistik user
$total_ujian = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM hasil_ujian WHERE user_id = $user_id"))[0];
$avg_skor = mysqli_fetch_row(mysqli_query($conn,
    "SELECT ROUND(AVG(skor/skor_maks*100),1) FROM hasil_ujian
     WHERE user_id = $user_id AND skor_maks > 0"))[0] ?? 0;
$lulus = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM hasil_ujian
     WHERE user_id = $user_id AND skor_maks > 0
     AND (skor/skor_maks) >= 0.75"))[0];

// Paket tersedia (belum pernah dikerjakan)
$sql_paket = "SELECT p.*, k.nama AS nama_kategori,
                     COUNT(s.id) AS jumlah_soal
              FROM paket_ujian p
              LEFT JOIN kategori k ON p.kategori_id = k.id
              LEFT JOIN soal s     ON s.paket_id    = p.id
              GROUP BY p.id
              ORDER BY p.created_at DESC";
$pakets = mysqli_fetch_all(mysqli_query($conn, $sql_paket), MYSQLI_ASSOC);

// Riwayat terbaru (3)
$sql_riwayat = "SELECT h.*, p.judul AS judul_paket
                FROM hasil_ujian h
                JOIN paket_ujian p ON h.paket_id = p.id
                WHERE h.user_id = $user_id
                ORDER BY h.dikerjakan_at DESC LIMIT 3";
$riwayat = mysqli_fetch_all(mysqli_query($conn, $sql_riwayat), MYSQLI_ASSOC);

// ID paket yang sudah dikerjakan user
$sql_done = "SELECT paket_id FROM hasil_ujian WHERE user_id = $user_id";
$done_res = mysqli_query($conn, $sql_done);
$done_ids = [];
while ($row = mysqli_fetch_row($done_res)) $done_ids[] = $row[0];
?>

<div class="page-wrapper">
<div class="container">

  <!-- Greeting -->
  <div class="clean-card p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3 fade-in">
    <div>
      <h4 class="fw-800 mb-1" style="color:var(--text-dark); letter-spacing:-0.5px;">
        Halo, <?= htmlspecialchars($_SESSION['nama'] ?? '') ?>! 👋
      </h4>
      <p class="text-mid mb-0" style="font-size:0.95rem;">
        Siap berlatih hari ini? Pilih paket ujian di bawah ini.
      </p>
    </div>
    <a href="riwayat.php" class="btn btn-light-custom btn-sm hover-lift px-3">
      <i class="bi bi-clock-history me-1"></i> Lihat Riwayat
    </a>
  </div>

  <!-- Statistik -->
  <div class="row g-3 mb-5 fade-in delay-1">
    <?php
    $stats = [
      ['bi-journal-check', 'var(--primary-dark)', 'Ujian Diikuti',  $total_ujian],
      ['bi-graph-up',      'var(--accent-dark)',  'Rata-rata Skor', $avg_skor.'%'],
      ['bi-check-circle',  'var(--accent-dark)',  'Lulus (≥75%)',   $lulus],
      ['bi-trophy',        'var(--primary-dark)', 'Belum Lulus',    $total_ujian - $lulus],
    ];
    foreach ($stats as $s): ?>
    <div class="col-6 col-lg-3">
      <div class="clean-card p-3 d-flex align-items-center gap-3 hover-lift">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:48px;height:48px;background:var(--surface-hover); border:1px solid rgba(0,0,0,0.03);">
          <i class="bi <?= $s[0] ?>" style="color:<?= $s[1] ?>;font-size:1.1rem;"></i>
        </div>
        <div>
          <div class="fw-700" style="font-size:1.15rem;color:<?= $s[1] ?>;"><?= $s[3] ?></div>
          <div style="font-size:0.78rem;color:var(--text-light);"><?= $s[2] ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="row g-4 fade-in delay-2">

    <!-- Paket ujian -->
    <div class="col-12 col-lg-8">
      <h5 class="fw-800 mb-3" style="color:var(--text-dark);">
        <i class="bi bi-collection me-2" style="color:var(--accent);"></i>Paket Ujian Tersedia
      </h5>

      <?php if (empty($pakets)): ?>
        <div class="glass-card p-5 text-center">
          <i class="bi bi-inbox" style="font-size:2.5rem;color:var(--text-light);"></i>
          <p class="text-mid mt-3">Belum ada paket ujian.</p>
        </div>
      <?php else: ?>
        <div class="row g-3">
          <?php foreach ($pakets as $p):
            $sudah = in_array($p['id'], $done_ids);
          ?>
          <div class="col-12 col-md-6">
            <div class="clean-card p-4 h-100 d-flex flex-column hover-lift"
                 style="opacity:<?= $sudah ? '0.75' : '1' ?>;">

              <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="badge-mint">
                  <i class="bi bi-tag"></i> <?= htmlspecialchars($p['nama_kategori'] ?? 'Umum') ?>
                </span>
                <?php if ($sudah): ?>
                  <span class="badge-glass" style="font-size:0.72rem;">
                    <i class="bi bi-check-circle"></i> Sudah dikerjakan
                  </span>
                <?php endif; ?>
              </div>

              <h6 class="fw-600 mb-1" style="color:var(--text-dark);">
                <?= htmlspecialchars($p['judul']) ?>
              </h6>
              <p class="text-mid mb-3" style="font-size:0.8rem;flex-grow:1;">
                <?= htmlspecialchars(mb_strimwidth($p['deskripsi'] ?? '', 0, 60, '...')) ?>
              </p>

              <div class="d-flex justify-content-between align-items-center mt-auto pt-2"
                   style="border-top:1px solid var(--glass-border);">
                <div style="font-size:0.8rem;color:var(--text-light);">
                  <i class="bi bi-question-circle"></i> <?= $p['jumlah_soal'] ?> soal
                  <?php if ($p['durasi_menit']): ?>
                    &nbsp;·&nbsp;<i class="bi bi-clock"></i> <?= $p['durasi_menit'] ?> mnt
                  <?php endif; ?>
                </div>
                <a href="ujian.php?paket_id=<?= $p['id'] ?>"
                   class="btn <?= $sudah ? 'btn-light-custom' : 'btn-accent-glass' ?> btn-sm hover-lift px-3">
                  <i class="bi bi-<?= $sudah ? 'arrow-repeat' : 'play-fill' ?>"></i>
                  <?= $sudah ? 'Ulangi' : 'Mulai' ?>
                </a>
              </div>

            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Riwayat singkat -->
    <div class="col-12 col-lg-4">
      <h5 class="fw-800 mb-3" style="color:var(--text-dark);">
        <i class="bi bi-clock-history me-2" style="color:var(--primary);"></i>Riwayat Terbaru
      </h5>

      <?php if (empty($riwayat)): ?>
        <div class="glass-card p-4 text-center">
          <i class="bi bi-inbox" style="font-size:2rem;color:var(--text-light);"></i>
          <p class="text-mid mt-2 mb-0" style="font-size:0.875rem;">Belum ada riwayat.</p>
        </div>
      <?php else: ?>
        <?php foreach ($riwayat as $r):
          $pct   = $r['skor_maks'] > 0
                 ? round($r['skor'] / $r['skor_maks'] * 100) : 0;
          $color = $pct >= 75 ? 'var(--accent-dark)'
                 : ($pct >= 50 ? 'var(--warning)' : 'var(--danger)');
        ?>
        <div class="clean-card p-3 mb-3 hover-lift">
          <div class="fw-600 mb-1" style="font-size:0.875rem;color:var(--text-dark);">
            <?= htmlspecialchars($r['judul_paket']) ?>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-700" style="font-size:1.1rem;color:<?= $color ?>;">
              <?= $pct ?>%
            </span>
            <span style="font-size:0.78rem;color:var(--text-light);">
              <?= date('d M Y', strtotime($r['dikerjakan_at'])) ?>
            </span>
          </div>
          <div class="progress mt-2" style="height:4px;border-radius:10px;">
            <div class="progress-bar"
                 style="width:<?= $pct ?>%;background:<?= $color ?>;border-radius:10px;"></div>
          </div>
        </div>
        <?php endforeach; ?>

        <a href="riwayat.php" class="btn btn-primary-glass w-100 btn-sm mt-1">
          Lihat Semua Riwayat
        </a>
      <?php endif; ?>
    </div>

  </div>
</div>
</div>

<?php require_once '../../includes/footer.php'; ?>