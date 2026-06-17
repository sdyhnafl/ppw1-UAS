<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../../login.php'); exit;
}
$page_title = 'Kerjakan Ujian';
$base = '../../';
require_once '../../includes/config.php';

$user_id  = $_SESSION['user_id'];
$paket_id = (int)($_GET['paket_id'] ?? 0);
if (!$paket_id) { header('Location: dashboard.php'); exit; }

// Ambil info paket
$stmt = mysqli_prepare($conn, "SELECT * FROM paket_ujian WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $paket_id);
mysqli_stmt_execute($stmt);
$paket = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$paket) { header('Location: dashboard.php'); exit; }

// Ambil soal
$soals = mysqli_fetch_all(mysqli_query($conn,
    "SELECT * FROM soal WHERE paket_id = $paket_id ORDER BY id"), MYSQLI_ASSOC);
if (empty($soals)) { header('Location: dashboard.php?error=Paket+belum+memiliki+soal'); exit; }

// Proses submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skor     = 0;
    $skor_maks = 0;
    $jawabans = $_POST['jawaban'] ?? [];

    // Hitung skor
    foreach ($soals as $s) {
        $skor_maks += $s['bobot'];
        $jwb = strtoupper(trim($jawabans[$s['id']] ?? ''));
        if ($jwb === $s['kunci_jawaban']) {
            $skor += $s['bobot'];
        }
    }

    // Simpan hasil
    $stmt2 = mysqli_prepare($conn,
        "INSERT INTO hasil_ujian (user_id, paket_id, skor, skor_maks) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt2, 'iiii', $user_id, $paket_id, $skor, $skor_maks);
    mysqli_stmt_execute($stmt2);
    $hasil_id = mysqli_insert_id($conn);

    // Simpan detail jawaban
    $stmt3 = mysqli_prepare($conn,
        "INSERT INTO detail_jawaban (hasil_id, soal_id, jawaban_user, adalah_benar)
         VALUES (?, ?, ?, ?)");
    foreach ($soals as $s) {
        $jwb     = strtoupper(trim($jawabans[$s['id']] ?? ''));
        $benar   = (int)($jwb === $s['kunci_jawaban']);
        mysqli_stmt_bind_param($stmt3, 'iisi', $hasil_id, $s['id'], $jwb, $benar);
        mysqli_stmt_execute($stmt3);
    }

    header("Location: hasil.php?id=$hasil_id"); exit;
}

require_once '../../includes/user_header.php';
?>

<div class="container-fluid px-0">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-8">

      <!-- Header paket -->
      <div class="glass-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
          <div>
            <h5 class="fw-700 mb-1" style="color:var(--text-dark);">
              <?= htmlspecialchars($paket['judul']) ?>
            </h5>
            <p class="text-mid mb-0" style="font-size:0.875rem;">
              <?= count($soals) ?> soal
              <?php if ($paket['durasi_menit']): ?>
                &nbsp;·&nbsp; Durasi <?= $paket['durasi_menit'] ?> menit
              <?php endif; ?>
            </p>
          </div>

          <!-- Timer -->
          <?php if ($paket['durasi_menit']): ?>
          <div class="text-center">
            <div style="font-size:0.75rem;color:var(--text-light);margin-bottom:2px;">Sisa Waktu</div>
            <div id="timer" class="fw-700"
                 style="font-size:1.4rem;color:var(--primary-dark);">
              <?= sprintf('%02d:00', $paket['durasi_menit']) ?>
            </div>
          </div>
          <?php endif; ?>
        </div>

        <!-- Progress bar soal -->
        <div class="mt-3">
          <div class="d-flex justify-content-between mb-1"
               style="font-size:0.78rem;color:var(--text-light);">
            <span id="progress-text">0 / <?= count($soals) ?> terjawab</span>
            <span id="progress-pct">0%</span>
          </div>
          <div class="progress" style="height:6px;border-radius:10px;">
            <div id="progress-bar" class="progress-bar"
                 style="width:0%;background:var(--accent);border-radius:10px;transition:width 0.3s;">
            </div>
          </div>
        </div>
      </div>

      <!-- Form soal -->
      <form id="formUjian" method="POST" action="ujian.php?paket_id=<?= $paket_id ?>" novalidate>

        <?php foreach ($soals as $i => $s): ?>
        <div class="glass-card p-4 mb-3 soal-card" id="soal-<?= $s['id'] ?>">

          <!-- Nomor & tipe -->
          <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="fw-700" style="color:var(--primary-dark);font-size:0.875rem;">
              Soal <?= $i + 1 ?>
            </span>
            <span class="badge-glass" style="font-size:0.72rem;">
              <?= $s['tipe'] === 'pg' ? 'Pilihan Ganda' : 'True/False' ?>
            </span>
          </div>

          <!-- Pertanyaan -->
          <p class="fw-600 mb-3" style="color:var(--text-dark);line-height:1.6;">
            <?= htmlspecialchars($s['pertanyaan']) ?>
          </p>

          <!-- Pilihan -->
          <?php
          $pilihan = ['A' => $s['pilihan_a'], 'B' => $s['pilihan_b']];
          if ($s['tipe'] === 'pg') {
              if ($s['pilihan_c']) $pilihan['C'] = $s['pilihan_c'];
              if ($s['pilihan_d']) $pilihan['D'] = $s['pilihan_d'];
          }
          ?>
          <div class="d-flex flex-column gap-2">
            <?php foreach ($pilihan as $key => $val): ?>
            <label class="pilihan-label d-flex align-items-center gap-3 p-3 rounded-3"
                   style="cursor:pointer;background:rgba(255,255,255,0.4);
                          border:1.5px solid transparent;transition:all 0.15s;"
                   onmouseenter="if(!this.querySelector('input').checked) this.style.background='rgba(255,255,255,0.65)'"
                   onmouseleave="if(!this.querySelector('input').checked) this.style.background='rgba(255,255,255,0.4)'">
              <input type="radio" name="jawaban[<?= $s['id'] ?>]" value="<?= $key ?>"
                     class="jawaban-radio" data-soal="<?= $s['id'] ?>" style="display:none;">
              <span class="fw-700 d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width:30px;height:30px;border-radius:50%;
                           background:rgba(91,164,207,0.15);color:var(--primary-dark);">
                <?= $key ?>
              </span>
              <span style="font-size:0.875rem;color:var(--text-dark);">
                <?= htmlspecialchars($val) ?>
              </span>
            </label>
            <?php endforeach; ?>
          </div>

        </div>
        <?php endforeach; ?>

        <!-- Alert belum semua terjawab -->
        <div id="alert-incomplete" class="alert-glass alert alert-warning d-none mb-3">
          <i class="bi bi-exclamation-triangle me-2"></i>
          Masih ada soal yang belum dijawab. Yakin ingin submit?
        </div>

        <!-- Tombol submit -->
        <div class="glass-card p-4 d-flex gap-3">
          <a href="dashboard.php"
             class="btn btn-danger-glass"
             onclick="return confirm('Yakin keluar? Jawaban tidak akan tersimpan.')">
            <i class="bi bi-x-lg me-1"></i> Keluar
          </a>
          <button type="submit" id="btnSubmit" class="btn btn-accent-glass flex-grow-1">
            <i class="bi bi-send me-1"></i> Submit Ujian
          </button>
        </div>

      </form>

    </div>
  </div>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const totalSoal = <?= count($soals) ?>;
  const answered  = {};

  // ---- Pilihan jawaban interaktif ----
  document.querySelectorAll('.jawaban-radio').forEach(function (radio) {
    radio.addEventListener('change', function () {
      const soalId = this.dataset.soal;
      answered[soalId] = true;

      // Reset semua label di soal ini
      const labels = this.closest('.soal-card').querySelectorAll('.pilihan-label');
      labels.forEach(l => {
        l.style.background = 'rgba(255,255,255,0.4)';
        l.style.borderColor = 'transparent';
      });

      // Highlight yang dipilih
      this.closest('.pilihan-label').style.background = 'rgba(109,207,170,0.2)';
      this.closest('.pilihan-label').style.borderColor = 'var(--accent)';

      updateProgress();
    });
  });

  // ---- Update progress bar ----
  function updateProgress() {
    const done = Object.keys(answered).length;
    const pct  = Math.round(done / totalSoal * 100);
    document.getElementById('progress-bar').style.width  = pct + '%';
    document.getElementById('progress-text').textContent = done + ' / ' + totalSoal + ' terjawab';
    document.getElementById('progress-pct').textContent = pct + '%';
  }

  // ---- Validasi Submit ----
  document.getElementById('formUjian').addEventListener('submit', function (e) {
    const done = Object.keys(answered).length;
    if (done < totalSoal) {
      document.getElementById('alert-incomplete').classList.remove('d-none');
      if (!confirm('Masih ada soal yang belum dijawab. Yakin ingin mengumpulkan ujian?')) {
        e.preventDefault();
      }
    }
  });

  // ---- Timer ----
  const durasiMenit = <?= $paket['durasi_menit'] ? $paket['durasi_menit'] : 0 ?>;
  if (durasiMenit > 0) {
    let timeLeft = durasiMenit * 60;
    const timerDisplay = document.getElementById('timer');
    
    const interval = setInterval(function() {
      timeLeft--;
      
      const m = Math.floor(timeLeft / 60);
      const s = Math.floor(timeLeft % 60);
      timerDisplay.textContent = (m < 10 ? '0'+m : m) + ':' + (s < 10 ? '0'+s : s);
      
      if (timeLeft <= 0) {
        clearInterval(interval);
        alert('Waktu habis! Jawaban akan dikirim otomatis.');
        document.getElementById('formUjian').submit();
      }
    }, 1000);
  }
});
</script>

<?php require_once '../../includes/user_footer.php'; ?>

