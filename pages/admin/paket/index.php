<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
$page_title = 'Kelola Paket Ujian';
$base = '../../../';
require_once '../../../includes/config.php';
require_once '../../../includes/header.php';

$success = $_GET['success'] ?? '';
$error   = $_GET['error']   ?? '';

// Search
$search = trim($_GET['search'] ?? '');
$where  = $search
    ? "WHERE p.judul LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'"
    : '';

// READ dengan pagination
$per_page    = 8;
$page        = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($page - 1) * $per_page;

$total_row   = mysqli_fetch_row(mysqli_query($conn,
    "SELECT COUNT(*) FROM paket_ujian p $where"))[0];
$total_pages = ceil($total_row / $per_page);

$sql = "SELECT p.*, k.nama AS nama_kategori, COUNT(s.id) AS jumlah_soal
        FROM paket_ujian p
        LEFT JOIN kategori k ON p.kategori_id = k.id
        LEFT JOIN soal s     ON s.paket_id    = p.id
        $where
        GROUP BY p.id
        ORDER BY p.created_at DESC
        LIMIT $per_page OFFSET $offset";
$pakets = mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);

// Untuk dropdown kategori
$kategoris = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama"), MYSQLI_ASSOC);
?>

<div class="page-wrapper">
<div class="container">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-700 mb-1" style="color:var(--text-dark);">Kelola Paket Ujian</h4>
      <p class="text-mid mb-0" style="font-size:0.875rem;"><?= $total_row ?> paket ditemukan</p>
    </div>
    <a href="create.php" class="btn btn-accent-glass">
      <i class="bi bi-plus-lg me-1"></i> Tambah Paket
    </a>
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

  <!-- Search -->
  <div class="glass-card p-3 mb-4">
    <form method="GET" action="index.php" id="formSearch">
      <div class="input-group">
        <span class="input-group-text"
              style="background:rgba(255,255,255,0.5);border:1px solid var(--glass-border);border-right:0;">
          <i class="bi bi-search" style="color:var(--text-light);"></i>
        </span>
        <input type="text" name="search" id="searchInput"
               class="form-control form-control-glass" style="border-left:0;"
               placeholder="Cari paket ujian..."
               value="<?= htmlspecialchars($search) ?>">
        <?php if ($search): ?>
          <a href="index.php" class="btn btn-danger-glass btn-sm ms-2">
            <i class="bi bi-x-lg"></i>
          </a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Tabel -->
  <div class="glass-card p-4">
    <?php if (empty($pakets)): ?>
      <div class="text-center py-5">
        <i class="bi bi-collection" style="font-size:2.5rem;color:var(--text-light);"></i>
        <p class="text-mid mt-3">Belum ada paket ujian.</p>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-glass mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Judul Paket</th>
              <th>Kategori</th>
              <th>Soal</th>
              <th>Durasi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($pakets as $i => $p): ?>
            <tr>
              <td style="color:var(--text-light);font-size:0.875rem;">
                <?= $offset + $i + 1 ?>
              </td>
              <td>
                <div class="fw-600" style="font-size:0.875rem;">
                  <?= htmlspecialchars($p['judul']) ?>
                </div>
                <div style="font-size:0.78rem;color:var(--text-light);">
                  <?= htmlspecialchars(mb_strimwidth($p['deskripsi'] ?? '', 0, 50, '...')) ?>
                </div>
              </td>
              <td><span class="badge-mint"><?= htmlspecialchars($p['nama_kategori'] ?? '-') ?></span></td>
              <td><span class="badge-glass"><i class="bi bi-question-circle"></i> <?= $p['jumlah_soal'] ?></span></td>
              <td style="font-size:0.875rem;color:var(--text-mid);">
                <?= $p['durasi_menit'] ? $p['durasi_menit'].' mnt' : '-' ?>
              </td>
              <td>
                <div class="d-flex gap-2">
                  <a href="../soal/index.php?paket_id=<?= $p['id'] ?>"
                     class="btn btn-accent-glass btn-sm" title="Kelola Soal">
                    <i class="bi bi-question-lg"></i>
                  </a>
                  <a href="edit.php?id=<?= $p['id'] ?>"
                     class="btn btn-primary-glass btn-sm" title="Edit">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="delete.php?id=<?= $p['id'] ?>"
                     class="btn btn-danger-glass btn-sm" title="Hapus"
                     onclick="return confirmDelete('Hapus paket ujian ini? Semua soal di dalamnya juga akan terhapus.')">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if ($total_pages > 1): ?>
      <div class="d-flex justify-content-center mt-4">
        <nav>
          <ul class="pagination mb-0" style="gap:6px;">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item">
              <a class="page-link <?= $i === $page ? 'active' : '' ?>"
                 href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
                 style="background:<?= $i === $page ? 'var(--primary)' : 'rgba(255,255,255,0.5)' ?>;
                        color:<?= $i === $page ? '#fff' : 'var(--text-mid)' ?>;
                        border:1px solid var(--glass-border);border-radius:8px;">
                <?= $i ?>
              </a>
            </li>
            <?php endfor; ?>
          </ul>
        </nav>
      </div>
      <?php endif; ?>

    <?php endif; ?>
  </div>

</div>
</div>

<script>
// Live search dengan addEventListener
document.getElementById('searchInput').addEventListener('input', function() {
  clearTimeout(this._timer);
  const val = this.value;
  this._timer = setTimeout(() => {
    document.getElementById('formSearch').submit();
  }, 600);
});
</script>

<?php require_once '../../../includes/footer.php'; ?>