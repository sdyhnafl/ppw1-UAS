<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
$page_title = 'Kelola Kategori';
$base = '../../../';
require_once '../../../includes/config.php';
require_once '../../../includes/header.php';

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';

// READ
$kategori = mysqli_fetch_all(
    mysqli_query($conn, "SELECT k.*, COUNT(p.id) AS jumlah_paket
                          FROM kategori k
                          LEFT JOIN paket_ujian p ON p.kategori_id = k.id
                          GROUP BY k.id ORDER BY k.id DESC"),
    MYSQLI_ASSOC
);
?>

<div class="page-wrapper">
<div class="container">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-700 mb-1" style="color:var(--text-dark);">Kelola Kategori</h4>
      <p class="text-mid mb-0" style="font-size:0.875rem;"><?= count($kategori) ?> kategori tersedia</p>
    </div>
    <button class="btn btn-accent-glass" data-bs-toggle="modal" data-bs-target="#modalTambah">
      <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </button>
  </div>

  <?php if ($success): ?>
    <div class="alert-glass alert alert-success alert-auto-hide d-flex gap-2 align-items-center mb-4">
      <i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert-glass alert alert-danger alert-auto-hide d-flex gap-2 align-items-center mb-4">
      <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <div class="glass-card p-4">
    <?php if (empty($kategori)): ?>
      <div class="text-center py-5">
        <i class="bi bi-tag" style="font-size:2.5rem;color:var(--text-light);"></i>
        <p class="text-mid mt-3">Belum ada kategori. Tambahkan sekarang!</p>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-glass mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Nama Kategori</th>
              <th>Deskripsi</th>
              <th>Jumlah Paket</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($kategori as $i => $k): ?>
            <tr>
              <td style="color:var(--text-light);font-size:0.875rem;"><?= $i + 1 ?></td>
              <td class="fw-600"><?= htmlspecialchars($k['nama']) ?></td>
              <td style="font-size:0.875rem;color:var(--text-mid);">
                <?= htmlspecialchars($k['deskripsi'] ?? '-') ?>
              </td>
              <td>
                <span class="badge-mint"><?= $k['jumlah_paket'] ?> paket</span>
              </td>
              <td>
                <div class="d-flex gap-2">
                  <button class="btn btn-primary-glass btn-sm"
                          onclick="openEditModal(<?= $k['id'] ?>, '<?= addslashes(htmlspecialchars($k['nama'])) ?>', '<?= addslashes(htmlspecialchars($k['deskripsi'] ?? '')) ?>')">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <a href="delete.php?id=<?= $k['id'] ?>"
                     class="btn btn-danger-glass btn-sm"
                     onclick="return confirmDelete('Hapus kategori ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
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

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content glass-card border-0">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-700">Tambah Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formTambah" method="POST" action="store.php" novalidate>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Nama Kategori</label>
            <input type="text" name="nama" id="tambah-nama"
                   class="form-control form-control-glass" placeholder="Contoh: Matematika">
            <div class="field-error" id="err-tambah-nama">
              <i class="bi bi-exclamation-circle"></i> Nama kategori wajib diisi.
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Deskripsi</label>
            <textarea name="deskripsi" class="form-control form-control-glass"
                      rows="3" placeholder="Deskripsi singkat (opsional)"></textarea>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-danger-glass btn-sm"
                  data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-accent-glass btn-sm">
            <i class="bi bi-check-lg me-1"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content glass-card border-0">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-700">Edit Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEdit" method="POST" action="update.php" novalidate>
        <input type="hidden" name="id" id="edit-id">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Nama Kategori</label>
            <input type="text" name="nama" id="edit-nama"
                   class="form-control form-control-glass">
            <div class="field-error" id="err-edit-nama">
              <i class="bi bi-exclamation-circle"></i> Nama kategori wajib diisi.
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-600" style="font-size:0.875rem;">Deskripsi</label>
            <textarea name="deskripsi" id="edit-deskripsi"
                      class="form-control form-control-glass" rows="3"></textarea>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-danger-glass btn-sm"
                  data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-glass btn-sm">
            <i class="bi bi-check-lg me-1"></i> Update
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function openEditModal(id, nama, deskripsi) {
  document.getElementById('edit-id').value        = id;
  document.getElementById('edit-nama').value      = nama;
  document.getElementById('edit-deskripsi').value = deskripsi;
  new bootstrap.Modal(document.getElementById('modalEdit')).show();
}

// Validasi form tambah
document.getElementById('formTambah').addEventListener('submit', function(e) {
  const nama = document.getElementById('tambah-nama');
  const err  = document.getElementById('err-tambah-nama');
  if (nama.value.trim() === '') {
    err.classList.add('show');
    e.preventDefault();
  } else {
    err.classList.remove('show');
  }
});

// Validasi form edit
document.getElementById('formEdit').addEventListener('submit', function(e) {
  const nama = document.getElementById('edit-nama');
  const err  = document.getElementById('err-edit-nama');
  if (nama.value.trim() === '') {
    err.classList.add('show');
    e.preventDefault();
  } else {
    err.classList.remove('show');
  }
});
</script>

<?php require_once '../../../includes/footer.php'; ?>