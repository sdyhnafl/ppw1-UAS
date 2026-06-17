<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../../login.php'); exit;
}
$page_title = 'Detail Hasil Ujian';
$base = '../../../';
require_once '../../../includes/config.php';
require_once '../../../includes/header.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

// Ambil hasil ujian
$stmt = mysqli_prepare($conn,
    "SELECT h.*, u.nama AS nama_user, u.email,
            p.judul AS judul_paket, p.durasi_menit
     FROM hasil_ujian h
     JOIN users u       ON h.user_id  = u.id
     JOIN paket_ujian p ON h.paket_id = p.id
     WHERE h.id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$hasil) { header('Location: index.php?error=Data+tidak+ditemukan'); exit; }

// Ambil detail jawaban
$stmt2 = mysqli_prepare($conn,
    "SELECT d.*, s.pertanyaan, s.tipe,
            s.pilihan_a, s.pilihan_b, s.pilihan_c, s.pilihan_d,
            s.kunci_jawaban, s.bobot
     FROM detail_jawaban d
     JOIN soal s ON d.soal_id = s.id
     WHERE d.hasil_id = ?
     ORDER BY d.id");
mysqli_stmt_bind_param($stmt2, 'i', $id);
mysqli_stmt_execute($stmt2);
$details = mysqli_fetch_all(mysqli_stmt_get_result($stmt2), MYSQLI_ASSOC);

$pct   = $hasil['skor_maks'] > 0
       ? round($hasil['skor'] / $hasil['skor_maks'] * 100) : 0;
$lulus = $pct >= 75;
$color = $pct >= 75 ? 'var(--accent-dark)'
       : ($pct >= 50 ? 'var(--warning)' : 'var(--danger)');
?>

<div class="page-wrapper">
<div class="container">

  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="index.php" class="btn btn-primary-glass btn-sm">
      <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-700 mb-0" style="color:var(--text-dark);">Detail Hasil Ujian</h4>
  </div>

  <div class="row g-4 mb-4">

    <!-- Info peserta -->
    <div class="col-12 col-md-6">
      <div class="glass-card p-4 h-100">
        <h6 class="fw-700 mb-3" style="color:var(--text-dark);">
          <i class="bi bi-person-circle me-2" style="color:var(--primary-dark);"></i>Info Peserta
        </h6>
        <table style="width:100%;font-size:0.875rem;">
          <tr>
            <td style="color:var(--text-light);padding-bottom:0.5rem;width:40%;">Nama</td>
            <td class="fw-600"><?= htmlspecialchars($hasil['nama_user']) ?></td>
          </tr>
          <tr>
            <td style="color:var(--text-light);padding-bottom:0.5rem;">Email</td>
            <td><?= htmlspecialchars($hasil['email']) ?></td>
          </tr>
          <tr>
            <td style="color:var(--text-light);padding-bottom:0.5rem;">Paket</td>
            <td class="fw-600"><?= htmlspecialchars($hasil['judul_paket']) ?></td>
          </tr>
          <tr>
            <td style="color:var(--text-light);">Dikerjakan</td>
            <td><?= date('d M Y H:i', strtotime($hasil['dikerjakan_at'])) ?></td>
          </tr>
        </table>
      </div>
    </div>

    <!-- Skor -->
    <div class="col-12 col-md-6">
      <div class="glass-card p-4 h-100 text-center d-flex flex-column align-items-center justify-content-center">
        <div style="font-size:0.875rem;color:var(--text-light);margin-bottom:0.5rem;">Skor Akhir</div>
        <div class="fw-700" style="font-size:3.5rem;color:<?= $color ?>;line-height:1;">
          <?= $pct ?>%
        </div>
        <div style="font-size:0.875rem;color:var(--text-mid);margin-top:0.25rem;">
          <?= $hasil['skor'] ?> / <?= $hasil['skor_maks'] ?> poin
        </div>
        <div class="progress mt-3" style="height:8px;border-radius:10px;width:180px;">
          <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $color ?>;border-radius:10px;"></div>
        </div>
        <div class="mt-3">
          <?php if ($lulus): ?>
            <span class="badge-mint" style="font-size:0.875rem;padding:0.4rem 1rem;">
              <i class="bi bi-check-circle me-1"></i> LULUS
            </span>
          <?php else: ?>
            <span style="background:rgba(224,122,122,0.15);color:var(--danger);
                         border:1px solid rgba(224,122,122,0.3);border-radius:20px;
                         padding:0.4rem 1rem;font-size:0.875rem;font-weight:600;">
              <i class="bi bi-x-circle me-1"></i> BELUM LULUS
            </span>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>

  <!-- Detail jawaban -->
  <div class="glass-card p-4">
    <h6 class="fw-700 mb-4" style="color:var(--text-dark);">
      <i class="bi bi-list-check me-2" style="color:var(--accent-dark);"></i>
      Review Jawaban (<?= count($details) ?> soal)
    </h6>

    <?php if (empty($details)): ?>
      <p class="text-mid text-center py-3">Tidak ada data jawaban.</p>
    <?php else: ?>
      <?php foreach ($details as $i => $d):
        $benar = $d['adalah_benar'];
        $pilihan = [
          'A' => $d['pilihan_a'], 'B' => $d['pilihan_b'],
          'C' => $d['pilihan_c'], 'D' => $d['pilihan_d'],
        ];
      ?>
      <div class="p-3 rounded-3 mb-3"
           style="background:<?= $benar
             ? 'rgba(109,207,170,0.1)' : 'rgba(224,122,122,0.08)' ?>;
                  border:1px solid <?= $benar
             ? 'rgba(109,207,170,0.3)' : 'rgba(224,122,122,0.2)' ?>;">

        <!-- Nomor & pertanyaan -->
        <div class="d-flex gap-2 mb-2">
          <span class="fw-700" style="color:var(--text-light);font-size:0.8rem;
                min-width:24px;"><?= $i + 1 ?>.</span>
          <div>
            <div class="fw-600" style="font-size:0.875rem;color:var(--text-dark);">
              <?= htmlspecialchars($d['pertanyaan']) ?>
            </div>
            <span class="badge-glass mt-1" style="font-size:0.72rem;">
              <?= $d['tipe'] === 'pg' ? 'Pilihan Ganda' : 'True/False' ?>
            </span>
          </div>
        </div>

        <!-- Pilihan jawaban -->
        <div class="row g-2 mb-2 ps-4">
          <?php foreach ($pilihan as $key => $val):
            if ($val === null) continue;
            $isKunci  = $key === $d['kunci_jawaban'];
            $isUser   = $key === $d['jawaban_user'];
            $bg = $isKunci
                ? 'rgba(109,207,170,0.2)'
                : ($isUser && !$benar ? 'rgba(224,122,122,0.15)' : 'transparent');
          ?>
          <div class="col-12 col-md-6">
            <div class="d-flex align-items-center gap-2 px-2 py-1 rounded-2"
                 style="background:<?= $bg ?>;font-size:0.82rem;">
              <span class="fw-700" style="color:var(--text-mid);min-width:18px;"><?= $key ?>.</span>
              <span><?= htmlspecialchars($val) ?></span>
              <?php if ($isKunci): ?>
                <i class="bi bi-check-circle-fill ms-auto" style="color:var(--accent-dark);"></i>
              <?php elseif ($isUser && !$benar): ?>
                <i class="bi bi-x-circle-fill ms-auto" style="color:var(--danger);"></i>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Jawaban user vs kunci -->
        <div class="d-flex gap-3 ps-4" style="font-size:0.8rem;">
          <span style="color:var(--text-light);">
            Jawaban kamu: <strong style="color:<?= $benar
              ? 'var(--accent-dark)' : 'var(--danger)' ?>;">
              <?= $d['jawaban_user'] ?>
            </strong>
          </span>
          <span style="color:var(--text-light);">
            Kunci: <strong style="color:var(--accent-dark);"><?= $d['kunci_jawaban'] ?></strong>
          </span>
          <span class="ms-auto fw-600" style="color:<?= $benar
            ? 'var(--accent-dark)' : 'var(--danger)' ?>;">
            <?= $benar ? '+' . $d['bobot'] . ' poin' : '0 poin' ?>
          </span>
        </div>

      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</div>
</div>

<?php require_once '../../../includes/footer.php'; ?>