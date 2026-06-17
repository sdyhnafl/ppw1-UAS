<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
$page_title = 'Edit Soal';
$base = '../../../';
require_once '../../../includes/config.php';
require_once '../../../includes/header.php';

$id    = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$error = '';
if (!$id) { header('Location: index.php?error=ID+tidak+valid'); exit; }

// Ambil data soal
$stmt = mysqli_prepare($conn, "SELECT * FROM soal WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$soal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$soal) { header('Location: index.php?error=Soal+tidak+ditemukan'); exit; }

$pakets = mysqli_fetch_all(mysqli_query($conn,
    "SELECT id, judul FROM paket_ujian ORDER BY judul"), MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paket_id   = (int)($_POST['paket_id']      ?? 0);
    $pertanyaan = trim($_POST['pertanyaan']      ?? '');
    $tipe       = $_POST['tipe']                ?? 'pg';
    $pilihan_a  = trim($_POST['pilihan_a']       ?? '');
    $pilihan_b  = trim($_POST['pilihan_b']       ?? '');
    $pilihan_c  = trim($_POST['pilihan_c']       ?? '');
    $pilihan_d  = trim($_POST['pilihan_d']       ?? '');
    $kunci      = strtoupper(trim($_POST['kunci_jawaban'] ?? ''));
    $bobot      = max(1, (int)($_POST['bobot']  ?? 1));

    if (!$paket_id || empty($pertanyaan) || empty($pilihan_a) || empty($pilihan_b) || empty($kunci)) {
        $error = 'Paket, pertanyaan, pilihan A & B, dan kunci jawaban wajib diisi.';
    } else {
        $pc = $tipe === 'tf' ? null : $pilihan_c;
        $pd = $tipe === 'tf' ? null : $pilihan_d;

        $stmt2 = mysqli_prepare($conn,
            "UPDATE soal
             SET paket_id=?, pertanyaan=?, tipe=?, pilihan_a=?, pilihan_b=?,
                 pilihan_c=?, pilihan_d=?, kunci_jawaban=?, bobot=?
             WHERE id=?");
        mysqli_stmt_bind_param($stmt2, 'issssssii',
            $paket_id, $pertanyaan, $tipe,
            $pilihan_a, $pilihan_b, $pc, $pd,
            $kunci, $bobot, $id);

        if (mysqli_stmt_execute($stmt2)) {
            header("Location: index.php?paket_id=$paket_id&success=Soal+berhasil+diupdate");
            exit;
        } else {
            $error = 'Gagal mengupdate soal.';
        }
    }
}

// Gunakan data POST jika ada error, fallback ke data DB
$d = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $soal;
?>

<div class="page-wrapper">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-8">

      <div class="d-flex align-items-center gap-3 mb-4">
        <a href="index.php?paket_id=<?= $soal['paket_id'] ?>"
           class="btn btn-primary-glass btn-sm">
          <i class="bi bi-arrow-left"></i>
        </a>
        <h4 class="fw-700 mb-0" style="color:var(--text-dark);">Edit Soal</h4>
      </div>

      <?php if ($error): ?>
        <div class="alert-glass alert alert-danger d-flex gap-2 align-items-center mb-4">
          <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <div class="glass-card p-4 p-md-5">
        <form id="formEditSoal" method="POST" action="edit.php?id=<?= $id ?>" novalidate>
          <input type="hidden" name="id" value="<?= $id ?>">

          <!-- Paket -->
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">
              Paket Ujian <span style="color:var(--danger);">*</span>
            </label>
            <select name="paket_id" class="form-control form-control-glass">
              <option value="">-- Pilih Paket --</option>
              <?php foreach ($pakets as $p): ?>
              <option value="<?= $p['id'] ?>"
                <?= $p['id'] == ($d['paket_id'] ?? $soal['paket_id']) ? 'selected' : '' ?>>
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
                  <?= ($d['tipe'] ?? 'pg') === 'pg' ? 'checked' : '' ?>>
                <span class="badge-glass">Pilihan Ganda</span>
              </label>
              <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                <input type="radio" name="tipe" value="tf" id="tipe-tf"
                  <?= ($d['tipe'] ?? '') === 'tf' ? 'checked' : '' ?>>
                <span class="badge-mint">True / False</span>
              </label>
            </div>
          </div>

          <!-- Pertanyaan -->
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">
              Pertanyaan <span style="color:var(--danger);">*</span>
            </label>
            <textarea name="pertanyaan" class="form-control form-control-glass"
                      rows="3"><?= htmlspecialchars($d['pertanyaan'] ?? '') ?></textarea>
            <div class="field-error" id="err-pertanyaan">
              <i class="bi bi-exclamation-circle"></i> Pertanyaan wajib diisi.
            </div>
          </div>

          <!-- Pilihan A & B -->
          <div class="row g-3 mb-3">
            <div class="col-12 col-md-6">
              <label class="form-label fw-600" style="font-size:0.875rem;" id="label-a">
                <?= ($d['tipe'] ?? 'pg') === 'tf' ? 'A — True' : 'A' ?>
              </label>
              <input type="text" name="pilihan_a" class="form-control form-control-glass"
                     value="<?= htmlspecialchars($d['pilihan_a'] ?? '') ?>">
              <div class="field-error" id="err-a">
                <i class="bi bi-exclamation-circle"></i> Pilihan A wajib diisi.
              </div>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-600" style="font-size:0.875rem;" id="label-b">
                <?= ($d['tipe'] ?? 'pg') === 'tf' ? 'B — False' : 'B' ?>
              </label>
              <input type="text" name="pilihan_b" class="form-control form-control-glass"
                     value="<?= htmlspecialchars($d['pilihan_b'] ?? '') ?>">
              <div class="field-error" id="err-b">
                <i class="bi bi-exclamation-circle"></i> Pilihan B wajib diisi.
              </div>
            </div>
          </div>

          <!-- Pilihan C & D (hanya PG) -->
          <div id="pilihan-cd" class="row g-3 mb-3"
               style="<?= ($d['tipe'] ?? 'pg') === 'tf' ? 'display:none;' : '' ?>">
            <div class="col-12 col-md-6">
              <label class="form-label fw-600" style="font-size:0.875rem;">C</label>
              <input type="text" name="pilihan_c" class="form-control form-control-glass"
                     value="<?= htmlspecialchars($d['pilihan_c'] ?? '') ?>">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-600" style="font-size:0.875rem;">D</label>
              <input type="text" name="pilihan_d" class="form-control form-control-glass"
                     value="<?= htmlspecialchars($d['pilihan_d'] ?? '') ?>">
            </div>
          </div>

          <!-- Kunci & Bobot -->
          <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
              <label class="form-label fw-600" style="font-size:0.875rem;">
                Kunci Jawaban <span style="color:var(--danger);">*</span>
              </label>
              <select name="kunci_jawaban" id="kunci-select"
                      class="form-control form-control-glass">
                <option value="">-- Pilih Kunci --</option>
                <?php
                $opsi_kunci = ($d['tipe'] ?? 'pg') === 'tf'
                    ? ['A' => 'A (True)', 'B' => 'B (False)']
                    : ['A' => 'A', 'B' => 'B', 'C' => 'C', 'D' => 'D'];
                foreach ($opsi_kunci as $val => $label): ?>
                <option value="<?= $val ?>"
                  <?= ($d['kunci_jawaban'] ?? '') === $val ? 'selected' : '' ?>>
                  <?= $label ?>
                </option>
                <?php endforeach; ?>
              </select>
              <div class="field-error" id="err-kunci">
                <i class="bi bi-exclamation-circle"></i> Kunci jawaban wajib dipilih.
              </div>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-600" style="font-size:0.875rem;">Bobot Poin</label>
              <input type="number" name="bobot" class="form-control form-control-glass"
                     min="1" value="<?= htmlspecialchars($d['bobot'] ?? 1) ?>">
            </div>
          </div>

          <div class="d-flex gap-3">
            <button type="submit" class="btn btn-primary-glass flex-grow-1">
              <i class="bi bi-check-lg me-1"></i> Update Soal
            </button>
            <a href="index.php?paket_id=<?= $soal['paket_id'] ?>"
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
  const tipePG    = document.getElementById('tipe-pg');
  const tipeTF    = document.getElementById('tipe-tf');
  const pilihanCD = document.getElementById('pilihan-cd');
  const kunciSel  = document.getElementById('kunci-select');
  const labelA    = document.getElementById('label-a');
  const labelB    = document.getElementById('label-b');
  const inputA    = document.querySelector('[name="pilihan_a"]');
  const inputB    = document.querySelector('[name="pilihan_b"]');

  function updateTipe(autoFill) {
    if (tipeTF.checked) {
      pilihanCD.style.display = 'none';
      labelA.textContent = 'A — True';
      labelB.textContent = 'B — False';
      if (autoFill) {
        inputA.value = 'True';
        inputB.value = 'False';
      }
      kunciSel.innerHTML = `
        <option value="">-- Pilih Kunci --</option>
        <option value="A" <?= ($d['kunci_jawaban']??'')==='A'&&($d['tipe']??'')==='tf'?'selected':'' ?>>A (True)</option>
        <option value="B" <?= ($d['kunci_jawaban']??'')==='B'&&($d['tipe']??'')==='tf'?'selected':'' ?>>B (False)</option>`;
    } else {
      pilihanCD.style.display = '';
      labelA.textContent = 'A';
      labelB.textContent = 'B';
      kunciSel.innerHTML = `
        <option value="">-- Pilih Kunci --</option>
        <option value="A" <?= ($d['kunci_jawaban']??'')==='A'&&($d['tipe']??'')==='pg'?'selected':'' ?>>A</option>
        <option value="B" <?= ($d['kunci_jawaban']??'')==='B'&&($d['tipe']??'')==='pg'?'selected':'' ?>>B</option>
        <option value="C" <?= ($d['kunci_jawaban']??'')==='C'?'selected':'' ?>>C</option>
        <option value="D" <?= ($d['kunci_jawaban']??'')==='D'?'selected':'' ?>>D</option>`;
    }
  }

  // Inisiasi tanpa auto-fill (data sudah dari DB)
  updateTipe(false);

  // Saat user ganti tipe → auto-fill
  tipePG.addEventListener('change', () => updateTipe(true));
  tipeTF.addEventListener('change', () => updateTipe(true));

  // Validasi submit
  document.getElementById('formEditSoal').addEventListener('submit', function (e) {
    let valid = true;

    const checks = [
      [document.querySelector('[name="paket_id"]'),   'err-paket',      v => !v.value],
      [document.querySelector('[name="pertanyaan"]'), 'err-pertanyaan', v => !v.value.trim()],
      [inputA,                                        'err-a',          v => !v.value.trim()],
      [inputB,                                        'err-b',          v => !v.value.trim()],
      [kunciSel,                                      'err-kunci',      v => !v.value],
    ];

    checks.forEach(([el, errId, isError]) => {
      const err = document.getElementById(errId);
      if (isError(el)) {
        err.classList.add('show');
        valid = false;
      } else {
        err.classList.remove('show');
      }
    });

    if (!valid) { e.preventDefault(); return; }
    if (!confirm('Yakin ingin menyimpan perubahan soal ini?')) e.preventDefault();
  });
});
</script>

<?php require_once '../../../includes/footer.php'; ?>