<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../../login.php'); exit;
}
$page_title = 'Hasil Ujian';
$base = '../../';
require_once '../../includes/config.php';
require_once '../../includes/header.php';

$user_id  = $_SESSION['user_id'];
$hasil_id = (int)($_GET['id'] ?? 0);
if (!$hasil_id) { header('Location: dashboard.php'); exit; }

// Ambil hasil — pastikan milik user ini
$stmt = mysqli_prepare($conn,
    "SELECT h.*, p.judul AS judul_paket, p.durasi_menit
     FROM hasil_ujian h
     JOIN paket_ujian p ON h.paket_id = p.id
     WHERE h.id = ? AND h.user_id = ?");
mysqli_stmt_bind_param($stmt, 'ii', $hasil_id, $user_id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$hasil) { header('Location: dashboard.php'); exit; }

// Detail jawaban
$stmt2 = mysqli_prepare($conn,
    "SELECT d.*, s.pertanyaan, s.tipe,
            s.pilihan_a, s.pilihan_b, s.pilihan_c, s.pilihan_d,
            s.kunci_jawaban, s.bobot
     FROM detail_jawaban d
     JOIN soal s ON d.soal_id = s.id
     WHERE d.hasil_id = ? ORDER BY d.id");
mysqli_stmt_bind_param($stmt2, 'i', $hasil_id);
mysqli_stmt_execute($stmt2);
$details = mysqli_fetch_all(mysqli_stmt_get_result($stmt2), MYSQLI_ASSOC);

$pct   = $hasil['skor_maks'] > 0
       ? round($hasil['skor'] / $hasil['skor_maks'] * 100) : 0;
$lulus = $pct >= 75;
$color = $pct >= 75 ? 'var(--accent-dark)'
       : ($pct >= 50 ? 'var(--warning)' : 'var(--danger)');
$benar_count = count(array_filter($details, fn($d) => $d['adalah_benar']));
?>

<div class="page-wrapper">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-8">

      <!-- Skor utama -->
      <div class="glass-card p-5 text-center mb-4">
        <div style="font-size:0.875rem;color:var(--text-light);margin-bottom:0.5rem;">
          <?= htmlspecialchars($hasil['judul_paket']) ?>
        </div>

        <!-- Animasi skor -->
        <div id="skor-display" class="fw-700"
             style="font-size:5rem;color:<?= $color ?>;line-height:1;transition:all 0.5s;">
          0%
        </div>
        <div style="color:var(--text-mid);margin-top:0.25rem;">
          <?= $hasil['skor'] ?> / <?= $hasil['skor_maks'] ?> poin
        </div>

        <div class="progress my-3 mx-auto" style="height:10px;border-radius:10px;max-width:300px;">
          <div id="progress-result" class="progress-bar"
               style="width:0%;background:<?= $color ?>;border-radius:10px;transition:width 1s;">
          </div>
        </div>

        <?php if ($lulus): ?>
          <div class="badge-mint d-inline-block px-4 py-2" style="font-size:1rem;">
            <i class="bi bi-trophy-fill me-1"></i> LULUS
          </div>
        <?php else: ?>
          <div style="background:rgba(224,122,122,0.15);color:var(--danger);
                      border:1px solid rgba(224,122,122,0.3);border-radius:20px;
                      display:inline-block;padding:0.4rem 1.5rem;font-size:1rem;font-weight:700;">
            <i class="bi bi-x-circle me-1"></i> BELUM LULUS
          </div>
        <?php endif; ?>

        <!-- Ringkasan -->
        <div class="row g-3 mt-4">
          <?php
          $infos = [
            ['bi-check-circle', 'var(--accent-dark)', 'Benar',  $benar_count],
            ['bi-x-circle',     'var(--danger)',       'Salah',  count($details) - $benar_count],
            ['bi-question-circle','var(--primary-dark)','Total', count($details)],
          ];
          foreach ($infos as $inf): ?>
          <div class="col-4">
            <div class="p-3 rounded-3" style="background:rgba(255,255,255,0.3);">
              <i class="bi <?= $inf[0] ?>" style="color:<?= $inf[1] ?>;font-size:1.2rem;"></i>
              <div class="fw-700 mt-1" style="color:<?= $inf[1] ?>;font-size:1.3rem;">
                <?= $inf[3] ?>
              </div>
              <div style="font-size:0.78rem;color:var(--text-light);"><?= $inf[2] ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Aksi -->
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
          <a href="ujian.php?paket_id=<?= $hasil['paket_id'] ?>"
             class="btn btn-primary-glass">
            <i class="bi bi-arrow-repeat me-1"></i> Ulangi Ujian
          </a>
          <a href="dashboard.php" class="btn btn-accent-glass">
            <i class="bi bi-grid me-1"></i> Dashboard
          </a>
        </div>
      </div>

      <!-- Review jawaban -->
      <h5 class="fw-700 mb-3" style="color:var(--text-dark);">
        <i class="bi bi-list-check me-2" style="color:var(--accent-dark);"></i>Review Jawaban
      </h5>

      <?php foreach ($details as $i => $d):
        $pilihan = [
          'A' => $d['pilihan_a'], 'B' => $d['pilihan_b'],
          'C' => $d['pilihan_c'], 'D' => $d['pilihan_d'],
        ];
      ?>
      <div class="glass-card p-4 mb-3"
           style="border-left:4px solid <?= $d['adalah_benar']
             ? 'var(--accent)' : 'var(--danger)' ?>;">

        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="fw-700" style="color:var(--text-light);font-size:0.8rem;">
            Soal <?= $i + 1 ?>
          </span>
          <?php if ($d['adalah_benar']): ?>
            <span class="badge-mint" style="font-size:0.72rem;">
              <i class="bi bi-check-circle"></i> Benar +<?= $d['bobot'] ?> poin
            </span>
          <?php else: ?>
            <span style="background:rgba(224,122,122,0.15);color:var(--danger);
                         border:1px solid rgba(224,122,122,0.3);border-radius:20px;
                         padding:0.25rem 0.6rem;font-size:0.72rem;font-weight:600;">
              <i class="bi bi-x-circle"></i> Salah
            </span>
          <?php endif; ?>
        </div>

        <p class="fw-600 mb-3" style="font-size:0.875rem;color:var(--text-dark);">
          <?= htmlspecialchars($d['pertanyaan']) ?>
        </p>

        <div class="d-flex flex-column gap-2">
          <?php foreach ($pilihan as $key => $val):
            if ($val === null) continue;
            $isKunci = $key === $d['kunci_jawaban'];
            $isUser  = $key === $d['jawaban_user'];
            $bg = $isKunci
                ? 'rgba(109,207,170,0.2)'
                : ($isUser && !$d['adalah_benar'] ? 'rgba(224,122,122,0.15)' : 'rgba(255,255,255,0.3)');
            $border = $isKunci
                ? 'var(--accent)'
                : ($isUser && !$d['adalah_benar'] ? 'var(--danger)' : 'transparent');
          ?>
          <div class="d-flex align-items-center gap-3 p-2 rounded-3"
               style="background:<?= $bg ?>;border:1.5px solid <?= $border ?>;">
            <span class="fw-700 flex-shrink-0"
                  style="width:28px;height:28px;border-radius:50%;
                         background:rgba(91,164,207,0.15);color:var(--primary-dark);
                         display:flex;align-items-center:center;justify-content:center;
                         font-size:0.8rem;text-align:center;line-height:28px;">
              <?= $key ?>
            </span>
            <span style="font-size:0.82rem;flex-grow:1;"><?= htmlspecialchars($val) ?></span>
            <?php if ($isKunci): ?>
              <i class="bi bi-check-circle-fill" style="color:var(--accent-dark);"></i>
            <?php elseif ($isUser && !$d['adalah_benar']): ?>
              <i class="bi bi-x-circle-fill" style="color:var(--danger);"></i>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>

      </div>
      <?php endforeach; ?>

    </div>
  </div>
</div>
</div>

<script>
// Animasi skor saat halaman load
document.addEventListener('DOMContentLoaded', function () {
  const target    = <?= $pct ?>;
  const skorEl    = document.getElementById('skor-display');
  const barEl     = document.getElementById('progress-result');
  let current     = 0;

  const interval = setInterval(function () {
    current += 2;
    if (current >= target) {
      current = target;
      clearInterval(interval);
    }
    skorEl.textContent    = current + '%';
    barEl.style.width     = current + '%';
  }, 20);
});
</script>

<?php require_once '../../includes/footer.php'; ?>