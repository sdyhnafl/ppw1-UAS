<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
$page_title = 'Edit Paket Ujian';
$base = '../../../';
require_once '../../../includes/config.php';
require_once '../../../includes/header.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$kategoris = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama"), MYSQLI_ASSOC);
$error = '';

// Ambil data paket
$stmt = mysqli_prepare($conn, "SELECT * FROM paket_ujian WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$paket = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$paket) { header('Location: index.php?error=Paket+tidak+ditemukan'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul       = trim($_POST['judul']        ?? '');
    $deskripsi   = trim($_POST['deskripsi']    ?? '');
    $kategori_id = (int)($_POST['kategori_id'] ?? 0);
    $durasi      = (int)($_POST['durasi_menit'] ?? 0);

    if (empty($judul) || !$kategori_id) {
        $error = 'Judul dan kategori wajib diisi.';
    } else {
        if (!confirm_update()) { /* JS handles */ }
        $durasi_val = $durasi > 0 ? $durasi : null;
        $stmt2 = mysqli_prepare($conn,
            "UPDATE paket_ujian SET judul=?, deskripsi=?, kategori_id=?, durasi_menit=? WHERE id=?");
        mysqli_stmt_bind_param($stmt2, 'ssiii', $judul, $deskripsi, $kategori_id, $durasi_val, $id);

        if (mysqli_stmt_execute($stmt2)) {
            header('Location: index.php?success=Paket+berhasil+diupdate'); exit;
        } else {
            $error = 'Gagal mengupdate paket.';
        }
    }
}
?>

<div class="page-wrapper">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-7">

      <div class="d-flex align-items-center gap-3 mb-4">
        <a href="index.php" class="btn btn-primary-glass btn-sm">
          <i class="bi bi-arrow-left"></i>
        </a>
        <h4 class="fw-700 mb-0" style="color:var(--text-dark);">Edit Paket Ujian</h4>
      </div>

      <?php if ($error): ?>
        <div class="alert-glass alert alert-danger d-flex gap-2 align-items-center mb-4">
          <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <div class="glass-card p-4 p-md-5">
        <form id="formEdit" method="POST" action="edit.php" novalidate>
          <input type="hidden" name="id" value="<?= $id ?>">

          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Judul Paket <span style="color:var(--danger);">*</span></label>
            <input type="text" name="judul" class="form-control form-control-glass"
                   value="<?= htmlspecialchars($paket['judul']) ?>">
            <div class="field-error" id="err-judul">
              <i class="bi bi-exclamation-circle"></i> Judul wajib diisi.
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Kategori <span style="color:var(--danger);">*</span></label>
            <select name="kategori_id" class="form-control form-control-glass">
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($kategoris as $k): ?>
              <option value="<?= $k['id'] ?>"
                <?= $k['id'] == $paket['kategori_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($k['nama']) ?>
              </option>
              <?php endforeach; ?>
            </select>
            <div class="field-error" id="err-kategori">
              <i class="bi bi-exclamation-circle"></i> Kategori wajib dipilih.
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Deskripsi</label>
            <textarea name="deskripsi" class="form-control form-control-glass"
                      rows="3"><?= htmlspecialchars($paket['deskripsi'] ?? '') ?></textarea>
          </div>

          <div class="mb-4">
            <label class="form-label fw-600" style="font-size:0.875rem;">Durasi (menit)</label>
            <input type="number" name="durasi_menit" class="form-control form-control-glass"
                   min="1" value="<?= htmlspecialchars($paket['durasi_menit'] ?? '') ?>">
          </div>

          <div class="d-flex gap-3">
            <button type="submit" class="btn btn-primary-glass flex-grow-1">
              <i class="bi bi-check-lg me-1"></i> Update Paket
            </button>
            <a href="index.php" class="btn btn-danger-glass">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</div>

<script>
document.getElementById('formEdit').addEventListener('submit', function(e) {
  let valid = true;
  const judul    = document.querySelector('[name="judul"]');
  const kategori = document.querySelector('[name="kategori_id"]');

  if (judul.value.trim() === '') {
    document.getElementById('err-judul').classList.add('show');
    valid = false;
  } else {
    document.getElementById('err-judul').classList.remove('show');
  }
  if (!kategori.value) {
    document.getElementById('err-kategori').classList.add('show');
    valid = false;
  } else {
    document.getElementById('err-kategori').classList.remove('show');
  }

  if (!valid) { e.preventDefault(); return; }
  if (!confirm('Yakin ingin menyimpan perubahan paket ini?')) e.preventDefault();
});
</script>

<?php require_once '../../../includes/footer.php'; ?>