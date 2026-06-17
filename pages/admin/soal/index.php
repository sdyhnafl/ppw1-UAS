<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
$page_title = 'Kelola Soal';
$base = '../../../';
require_once '../../../includes/config.php';
require_once '../../../includes/header.php';

$success  = $_GET['success'] ?? '';
$error    = $_GET['error']   ?? '';
$paket_id = (int)($_GET['paket_id'] ?? 0);

// Info paket jika filter by paket
$paket_info = null;
if ($paket_id) {
    $sp = mysqli_prepare($conn, "SELECT * FROM paket_ujian WHERE id=?");
    mysqli_stmt_bind_param($sp, 'i', $paket_id);
    mysqli_stmt_execute($sp);
    $paket_info = mysqli_fetch_assoc(mysqli_stmt_get_result($sp));
}

$where  = $paket_id ? "WHERE s.paket_id = $paket_id" : '';
$per_page    = 10;
$page        = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($page - 1) * $per_page;
$total_row   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM soal s $where"))[0];
$total_pages = ceil($total_row / $per_page);

$sql = "SELECT s.*, p.judul AS judul_paket
        FROM soal s
        JOIN paket_ujian p ON s.paket_id = p.id
        $where
        ORDER BY s.paket_id, s.id
        LIMIT $per_page OFFSET $offset";
$soals = mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);

$pakets = mysqli_fetch_all(mysqli_query($conn, "SELECT id, judul FROM paket_ujian ORDER BY judul"), MYSQLI_ASSOC);
?>

<div class="page-wrapper">
<div class="container">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-700 mb-1" style="color:var(--text-dark);">
        Kelola Soal <?= $paket_info ? '— '.htmlspecialchars($paket_info['judul']) : '' ?>
      </h4>
      <p class="text-mid mb-0" style="font-size:0.875rem;"><?= $total_row ?> soal ditemukan</p>
    </div>
    <a href="create.php<?= $paket_id ? '?paket_id='.$paket_id : '' ?>"
       class="btn btn-accent-glass">
      <i class="bi bi-plus-lg me-1"></i> Tambah Soal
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

  <!-- Filter paket -->
  <div class="glass-card p-3 mb-4">
    <form method="GET" action="index.php">
      <div class="row g-2 align-items-center">
        <div class="col-12 col-md-6">
          <select name="paket_id" class="form-control form-control-glass"
                  onchange="this.form.submit()">
            <option value="">-- Semua Paket --</option>
            <?php foreach ($pakets as $p): ?>
            <option value="<?= $p['id'] ?>" <?= $p['id'] == $paket_id ? 'selected' : '' ?>>
              <?= htmlspecialchars($p['judul']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php if ($paket_id): ?>
        <div class="col-auto">
          <a href="index.php" class="btn btn-danger-glass btn-sm">
            <i class="bi bi-x-lg me-1"></i> Reset Filter
          </a>
        </div>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="glass-card p-4">
    <?php if (empty($soals)): ?>
      <div class="text-center py-5">
        <i class="bi bi-question-circle" style="font-size:2.5rem;color:var(--text-light);"></i>
        <p class="text-mid mt-3">Belum ada soal.</p>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-glass mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Pertanyaan</th>
              <th>Paket</th>
              <th>Tipe</th>
              <th>Kunci</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($soals as $i => $s): ?>
            <tr>
              <td style="color:var(--text-light);font-size:0.875rem;"><?= $offset + $i + 1 ?></td>
              <td style="font-size:0.875rem;max-width:300px;">
                <?= htmlspecialchars(mb_strimwidth($s['pertanyaan'], 0, 70, '...')) ?>
              </td>
              <td style="font-size:0.8rem;">
                <span class="badge-mint"><?= htmlspecialchars($s['judul_paket']) ?></span>
              </td>
              <td>
                <span class="badge-glass">
                  <?= $s['tipe'] === 'pg' ? 'Pilihan Ganda' : 'True/False' ?>
                </span>
              </td>
              <td>
                <span class="fw-700" style="color:var(--accent-dark);">
                  <?= htmlspecialchars($s['kunci_jawaban']) ?>
                </span>
              </td>
              <td>
                <div class="d-flex gap-2">
                  <a href="edit.php?id=<?= $s['id'] ?>"
                     class="btn btn-primary-glass btn-sm">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="delete.php?id=<?= $s['id'] ?>&paket_id=<?= $s['paket_id'] ?>"
                     class="btn btn-danger-glass btn-sm"
                     onclick="return confirmDelete('Hapus soal ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if ($total_pages > 1): ?>
      <div class="d-flex justify-content-center mt-4">
        <nav><ul class="pagination mb-0" style="gap:6px;">
          <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <li class="page-item">
            <a class="page-link"
               href="?page=<?= $i ?>&paket_id=<?= $paket_id ?>"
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

<?php require_once '../../../includes/footer.php'; ?>