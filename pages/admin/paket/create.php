<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
$page_title = 'Tambah Paket Ujian';
$base = '../../../';
require_once '../../../includes/config.php';
require_once '../../../includes/header.php';

$kategoris = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama"), MYSQLI_ASSOC);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul       = trim($_POST['judul']       ?? '');
    $deskripsi   = trim($_POST['deskripsi']   ?? '');
    $kategori_id = (int)($_POST['kategori_id'] ?? 0);
    $durasi      = (int)($_POST['durasi_menit'] ?? 0);
    $dibuat_oleh = $_SESSION['user_id'];

    if (empty($judul) || !$kategori_id) {
        $error = 'Judul dan kategori wajib diisi.';
    } else {
        $durasi_val = $durasi > 0 ? $durasi : null;
        $stmt = mysqli_prepare($conn,
            "INSERT INTO paket_ujian (judul, deskripsi, kategori_id, durasi_menit, dibuat_oleh)
             VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssiii', $judul, $deskripsi, $kategori_id, $durasi_val, $dibuat_oleh);

        if (mysqli_stmt_execute($stmt)) {
            header('Location: index.php?success=Paket+ujian+berhasil+ditambahkan'); exit;
        } else {
            $error = 'Gagal menyimpan paket ujian.';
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
        <h4 class="fw-700 mb-0" style="color:var(--text-dark);">Tambah Paket Ujian</h4>
      </div>

      <?php if ($error): ?>
        <div class="alert-glass alert alert-danger d-flex gap-2 align-items-center mb-4">
          <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <div class="glass-card p-4 p-md-5">
        <form id="formCreate" method="POST" action="create.php" novalidate>

          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Judul Paket <span style="color:var(--danger);">*</span></label>
            <input type="text" name="judul" class="form-control form-control-glass"
                   placeholder="Contoh: Matematika Dasar Kelas 10"
                   value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>">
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
                <?= (($_POST['kategori_id'] ?? '') == $k['id']) ? 'selected' : '' ?>>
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
                      rows="3" placeholder="Deskripsi singkat tentang paket ujian ini"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
          </div>

          <div class="mb-4">
            <label class="form-label fw-600" style="font-size:0.875rem;">
              Durasi (menit) <span style="color:var(--text-light);font-weight:400;">— opsional</span>
            </label>
            <input type="number" name="durasi_menit" class="form-control form-control-glass"
                   placeholder="Contoh: 30" min="1"
                   value="<?= htmlspecialchars($_POST['durasi_menit'] ?? '') ?>">
          </div>

          <div class="d-flex gap-3">
            <button type="submit" class="btn btn-accent-glass flex-grow-1">
              <i class="bi bi-check-lg me-1"></i> Simpan Paket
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
document.getElementById('formCreate').addEventListener('submit', function(e) {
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

  if (!valid) e.preventDefault();
});
</script>

<?php require_once '../../../includes/footer.php'; ?>