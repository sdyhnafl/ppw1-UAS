<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
$page_title = 'Tambah Soal';
$base = '../../../';
require_once '../../../includes/config.php';
require_once '../../../includes/header.php';

$pakets = mysqli_fetch_all(mysqli_query($conn, "SELECT id, judul FROM paket_ujian ORDER BY judul"), MYSQLI_ASSOC);
$error  = '';
$default_paket = (int)($_GET['paket_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paket_id    = (int)($_POST['paket_id']     ?? 0);
    $pertanyaan  = trim($_POST['pertanyaan']     ?? '');
    $tipe        = $_POST['tipe']               ?? 'pg';
    $pilihan_a   = trim($_POST['pilihan_a']      ?? '');
    $pilihan_b   = trim($_POST['pilihan_b']      ?? '');
    $pilihan_c   = trim($_POST['pilihan_c']      ?? '');
    $pilihan_d   = trim($_POST['pilihan_d']      ?? '');
    $kunci       = strtoupper(trim($_POST['kunci_jawaban'] ?? ''));
    $bobot       = max(1, (int)($_POST['bobot'] ?? 1));

    if (!$paket_id || empty($pertanyaan) || empty($pilihan_a) || empty($pilihan_b) || empty($kunci)) {
        $error = 'Paket, pertanyaan, pilihan A & B, dan kunci jawaban wajib diisi.';
    } else {
        $pc = $tipe === 'tf' ? null : $pilihan_c;
        $pd = $tipe === 'tf' ? null : $pilihan_d;
        $stmt = mysqli_prepare($conn,
            "INSERT INTO soal (paket_id, pertanyaan, tipe, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, bobot)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'issssssi',
            $paket_id, $pertanyaan, $tipe, $pilihan_a, $pilihan_b, $pc, $pd, $kunci, $bobot);

        // Ambil bobot terakhir
        $stmt2 = mysqli_prepare($conn,
            "INSERT INTO soal (paket_id, pertanyaan, tipe, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, bobot)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'isssssssi',
            $paket_id, $pertanyaan, $tipe, $pilihan_a, $pilihan_b, $pc, $pd, $kunci, $bobot);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?paket_id=$paket_id&success=Soal+berhasil+ditambahkan"); exit;
        } else {
            $error = 'Gagal menyimpan soal.';
        }
    }
}
?>

<div class="page-wrapper">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-8">

      <div class="d-flex align-items-center gap-3 mb-4">
        <a href="index.php<?= $default_paket ? '?paket_id='.$default_paket : '' ?>"
           class="btn btn-primary-glass btn-sm">
          <i class="bi bi-arrow-left"></i>
        </a>
        <h4 class="fw-700 mb-0" style="color:var(--text-dark);">Tambah Soal</h4>
      </div>

      <?php if ($error): ?>
        <div class="alert-glass alert alert-danger d-flex gap-2 align-items-center mb-4">
          <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <div class="glass-card p-4 p-md-5">
        <form id="formSoal" method="POST" action="create.php" novalidate>

          <!-- Paket -->
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Paket Ujian <span style="color:var(--danger);">*</span></label>
            <select name="paket_id" class="form-control form-control-glass">
              <option value="">-- Pilih Paket --</option>
              <?php foreach ($pakets as $p): ?>
              <option value="<?= $p['id'] ?>"
                <?= (($_POST['paket_id'] ?? $default_paket) == $p['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['judul']) ?>
              </option>
              <?php endforeach; ?>
            </select>
            <div class="field-error" id="err-paket">
              <i class="bi bi-exclamation-circle"></i> Paket wajib dipilih.
            </div>
          </div>

          <!-- Tipe soal -->
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Tipe Soal</label>
            <div class="d-flex gap-3">
              <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                <input type="radio" name="tipe" value="pg" id="tipe-pg"
                       <?= (($_POST['tipe'] ?? 'pg') === 'pg') ? 'checked' : '' ?>>
                <span class="badge-glass">Pilihan Ganda</span>
              </label>
              <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                <input type="radio" name="tipe" value="tf" id="tipe-tf"
                       <?= (($_POST['tipe'] ?? '') === 'tf') ? 'checked' : '' ?>>
                <span class="badge-mint">True / False</span>
              </label>
            </div>
          </div>

          <!-- Pertanyaan -->
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Pertanyaan <span style="color:var(--danger);">*</span></label>
            <textarea name="pertanyaan" class="form-control form-control-glass"
                      rows="3" placeholder="Tulis pertanyaan di sini..."><?= htmlspecialchars($_POST['pertanyaan'] ?? '') ?></textarea>
            <div class="field-error" id="err-pertanyaan">
              <i class="bi bi-exclamation-circle"></i> Pertanyaan wajib diisi.
            </div>
          </div>

          <!-- Pilihan jawaban -->
          <div id="pilihan-wrapper">
            <div class="row g-3 mb-3">
              <div class="col-12 col-md-6">
                <label class="form-label fw-600" style="font-size:0.875rem;" id="label-a">A</label>
                <input type="text" name="pilihan_a" class="form-control form-control-glass"
                       placeholder="Pilihan A"
                       value="<?= htmlspecialchars($_POST['pilihan_a'] ?? '') ?>">
                <div class="field-error" id="err-a">
                  <i class="bi bi-exclamation-circle"></i> Pilihan A wajib diisi.
                </div>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-600" style="font-size:0.875rem;" id="label-b">B</label>
                <input type="text" name="pilihan_b" class="form-control form-control-glass"
                       placeholder="Pilihan B"
                       value="<?= htmlspecialchars($_POST['pilihan_b'] ?? '') ?>">
                <div class="field-error" id="err-b">
                  <i class="bi bi-exclamation-circle"></i> Pilihan B wajib diisi.
                </div>
              </div>
            </div>

            <!-- C & D hanya untuk PG -->
            <div id="pilihan-cd" class="row g-3 mb-3">
              <div class="col-12 col-md-6">
                <label class="form-label fw-600" style="font-size:0.875rem;">C</label>
                <input type="text" name="pilihan_c" class="form-control form-control-glass"
                       placeholder="Pilihan C"
                       value="<?= htmlspecialchars($_POST['pilihan_c'] ?? '') ?>">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-600" style="font-size:0.875rem;">D</label>
                <input type="text" name="pilihan_d" class="form-control form-control-glass"
                       placeholder="Pilihan D"
                       value="<?= htmlspecialchars($_POST['pilihan_d'] ?? '') ?>">
              </div>
            </div>
          </div>

          <div class="row g-3 mb-4">
            <!-- Kunci jawaban -->
            <div class="col-12 col-md-6">
              <label class="form-label fw-600" style="font-size:0.875rem;">Kunci Jawaban <span style="color:var(--danger);">*</span></label>
              <select name="kunci_jawaban" id="kunci-select" class="form-control form-control-glass">
                <option value="">-- Pilih Kunci --</option>
                <?php foreach (['A','B','C','D'] as $opt): ?>
                <option value="<?= $opt ?>"
                  <?= (($_POST['kunci_jawaban'] ?? '') === $opt) ? 'selected' : '' ?>>
                  <?= $opt ?>
                </option>
                <?php endforeach; ?>
              </select>
              <div class="field-error" id="err-kunci">
                <i class="bi bi-exclamation-circle"></i> Kunci jawaban wajib dipilih.
              </div>
            </div>
            <!-- Bobot -->
            <div class="col-12 col-md-6">
              <label class="form-label fw-600" style="font-size:0.875rem;">Bobot Poin</label>
              <input type="number" name="bobot" class="form-control form-control-glass"
                     min="1" value="<?= htmlspecialchars($_POST['bobot'] ?? '1') ?>">
            </div>
          </div>

          <div class="d-flex gap-3">
            <button type="submit" class="btn btn-accent-glass flex-grow-1">
              <i class="bi bi-check-lg me-1"></i> Simpan Soal
            </button>
            <a href="index.php<?= $default_paket ? '?paket_id='.$default_paket : '' ?>"
               class="btn btn-danger-glass">Batal</a>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const tipePG   = document.getElementById('tipe-pg');
  const tipeTF   = document.getElementById('tipe-tf');
  const pilihanCD = document.getElementById('pilihan-cd');
  const kunciSel  = document.getElementById('kunci-select');
  const labelA    = document.getElementById('label-a');
  const labelB    = document.getElementById('label-b');

  function updateTipe() {
    if (tipeTF.checked) {
      pilihanCD.style.display = 'none';
      // Set nilai True/False otomatis
      document.querySelector('[name="pilihan_a"]').value = 'True';
      document.querySelector('[name="pilihan_b"]').value = 'False';
      labelA.textContent = 'A — True';
      labelB.textContent = 'B — False';
      // Hapus opsi C & D dari kunci
      kunciSel.innerHTML = `
        <option value="">-- Pilih Kunci --</option>
        <option value="A">A (True)</option>
        <option value="B">B (False)</option>`;
    } else {
      pilihanCD.style.display = '';
      document.querySelector('[name="pilihan_a"]').value = '';
      document.querySelector('[name="pilihan_b"]').value = '';
      labelA.textContent = 'A';
      labelB.textContent = 'B';
      kunciSel.innerHTML = `
        <option value="">-- Pilih Kunci --</option>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
        <option value="D">D</option>`;
    }
  }

  tipePG.addEventListener('change', updateTipe);
  tipeTF.addEventListener('change', updateTipe);
  updateTipe();

  // Validasi submit
  document.getElementById('formSoal').addEventListener('submit', function (e) {
    let valid = true;

    const paket      = document.querySelector('[name="paket_id"]');
    const pertanyaan = document.querySelector('[name="pertanyaan"]');
    const pA         = document.querySelector('[name="pilihan_a"]');
    const pB         = document.querySelector('[name="pilihan_b"]');
    const kunci      = document.getElementById('kunci-select');

    const checks = [
      [paket,      'err-paket',      !paket.value],
      [pertanyaan, 'err-pertanyaan', pertanyaan.value.trim() === ''],
      [pA,         'err-a',          pA.value.trim() === ''],
      [pB,         'err-b',          pB.value.trim() === ''],
      [kunci,      'err-kunci',      !kunci.value],
    ];

    checks.forEach(([, errId, isError]) => {
      document.getElementById(errId).classList.toggle('show', isError);
      if (isError) valid = false;
    });

    if (!valid) e.preventDefault();
  });
});
</script>

<?php require_once '../../../includes/footer.php'; ?>