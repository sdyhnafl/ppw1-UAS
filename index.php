<?php
session_start();    
$page_title = 'Beranda';
$base = '';
require_once 'includes/config.php';
require_once 'includes/header.php';

// Ambil paket ujian terbaru (6 card)
$sql = "SELECT p.*, k.nama AS nama_kategori,
               COUNT(s.id) AS jumlah_soal
        FROM paket_ujian p
        LEFT JOIN kategori k ON p.kategori_id = k.id
        LEFT JOIN soal s     ON s.paket_id    = p.id
        GROUP BY p.id
        ORDER BY p.created_at DESC
        LIMIT 6";
$result = mysqli_query($conn, $sql);
$pakets  = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Statistik singkat untuk hero
$total_paket = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM paket_ujian"))[0];
$total_soal  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM soal"))[0];
$total_user  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='user'"))[0];
?>

<!-- ===================== HERO ===================== -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Teks -->
      <div class="col-lg-6 fade-in">
        <span class="badge-mint mb-3 d-inline-block shadow-sm">
          <i class="bi bi-stars"></i> Platform Ujian Online
        </span>
        <h1 class="hero-title mb-4 slide-up delay-1">
          Belajar Lebih Cerdas<br>dengan <span>SoalKu</span>
        </h1>
        <p class="text-mid mb-4 slide-up delay-2" style="font-size:1.1rem; line-height:1.7;">
          Platform bank soal online yang memudahkan kamu berlatih ujian
          kapan saja dan di mana saja. Tersedia berbagai paket soal
          pilihan ganda dan true/false dengan sistem skoring otomatis.
        </p>

        <div class="d-flex flex-wrap gap-3 slide-up delay-3">
          <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn btn-accent-glass px-4 py-2 hover-lift">
              <i class="bi bi-person-plus me-1"></i> Mulai Sekarang
            </a>
            <a href="login.php" class="btn btn-light-custom px-4 py-2 hover-lift">
              <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </a>
          <?php elseif ($_SESSION['role'] === 'admin'): ?>
            <a href="pages/admin/dashboard.php" class="btn btn-primary-glass px-4 py-2 hover-lift">
              <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
            </a>
          <?php else: ?>
            <a href="pages/user/dashboard.php" class="btn btn-accent-glass px-4 py-2 hover-lift">
              <i class="bi bi-play-circle me-1"></i> Mulai Ujian
            </a>
          <?php endif; ?>
        </div>

        <!-- Statistik kecil -->
        <div class="d-flex flex-wrap gap-4 mt-5">
          <div>
            <div class="fw-700" style="font-size:1.6rem; color:var(--primary-dark);">
              <?= $total_paket ?>
            </div>
            <div class="text-mid" style="font-size:0.85rem;">Paket Ujian</div>
          </div>
          <div style="width:1px; background:var(--glass-border);"></div>
          <div>
            <div class="fw-700" style="font-size:1.6rem; color:var(--accent-dark);">
              <?= $total_soal ?>
            </div>
            <div class="text-mid" style="font-size:0.85rem;">Total Soal</div>
          </div>
          <div style="width:1px; background:var(--glass-border);"></div>
          <div>
            <div class="fw-700" style="font-size:1.6rem; color:var(--primary-dark);">
              <?= $total_user ?>
            </div>
            <div class="text-mid" style="font-size:0.85rem;">Pengguna</div>
          </div>
        </div>
      </div>

      <!-- Ilustrasi / dekorasi kanan -->
      <div class="col-lg-6 d-none d-lg-flex justify-content-center">
        <div class="position-relative" style="width:420px; height:380px;">

          <!-- Card dekorasi utama -->
          <div class="glass-card p-4 position-absolute"
               style="width:260px; top:20px; left:40px;">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center"
                   style="width:42px;height:42px;background:rgba(91,164,207,0.2);">
                <i class="bi bi-journal-text" style="color:var(--primary-dark);font-size:1.2rem;"></i>
              </div>
              <div>
                <div class="fw-600" style="font-size:0.9rem;">Paket Aktif</div>
                <div style="font-size:0.75rem;color:var(--text-light);">Matematika Dasar</div>
              </div>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <span class="badge-glass"><i class="bi bi-question-circle"></i> 15 Soal</span>
              <span class="badge-mint"><i class="bi bi-clock"></i> 30 mnt</span>
            </div>
          </div>

          <!-- Card dekorasi skor -->
          <div class="glass-card p-4 position-absolute"
               style="width:200px; bottom:40px; right:10px;">
            <div class="text-center">
              <div style="font-size:0.8rem;color:var(--text-light);margin-bottom:0.5rem;">
                Skor Terakhir
              </div>
              <div class="fw-700" style="font-size:2.2rem;color:var(--accent-dark);">85</div>
              <div style="font-size:0.75rem;color:var(--text-light);">dari 100</div>
              <div class="mt-2">
                <div class="progress" style="height:6px;border-radius:10px;">
                  <div class="progress-bar"
                       style="width:85%;background:var(--accent);border-radius:10px;"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Card dekorasi kategori -->
          <div class="glass-card px-3 py-2 position-absolute d-flex align-items-center gap-2"
               style="bottom:170px; left:10px;">
            <i class="bi bi-check-circle-fill" style="color:var(--accent-dark);"></i>
            <span style="font-size:0.82rem;font-weight:600;">Jawaban Terkirim!</span>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- ===================== PAKET UJIAN ===================== -->
<section class="py-5">
  <div class="container">

    <div class="text-center mb-5">
      <span class="badge-glass mb-2 d-inline-block">
        <i class="bi bi-collection"></i> Tersedia Sekarang
      </span>
      <h2 class="fw-700" style="color:var(--text-dark);">Paket Ujian Terbaru</h2>
      <p class="text-mid mt-2">Pilih paket yang sesuai dan mulai berlatih hari ini</p>
    </div>

    <?php if (empty($pakets)): ?>
      <div class="text-center py-5">
        <i class="bi bi-inbox" style="font-size:3rem;color:var(--text-light);"></i>
        <p class="text-mid mt-3">Belum ada paket ujian tersedia.</p>
      </div>
    <?php else: ?>
      <div class="row g-4 fade-in delay-2">
        <?php foreach ($pakets as $paket): ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="glass-card p-4 h-100 d-flex flex-column hover-lift">

            <!-- Header card -->
            <div class="d-flex justify-content-between align-items-start mb-3">
              <span class="badge-mint">
                <i class="bi bi-tag"></i>
                <?= htmlspecialchars($paket['nama_kategori'] ?? 'Umum') ?>
              </span>
              <?php if ($paket['durasi_menit']): ?>
                <span class="badge-glass">
                  <i class="bi bi-clock"></i> <?= $paket['durasi_menit'] ?> mnt
                </span>
              <?php endif; ?>
            </div>

            <!-- Judul & deskripsi -->
            <h5 class="fw-600 mb-2" style="color:var(--text-dark);">
              <?= htmlspecialchars($paket['judul']) ?>
            </h5>
            <p class="text-mid mb-3" style="font-size:0.875rem;line-height:1.6;flex-grow:1;">
              <?= htmlspecialchars($paket['deskripsi'] ?? 'Tidak ada deskripsi.') ?>
            </p>

            <!-- Footer card -->
            <div class="d-flex justify-content-between align-items-center mt-auto pt-3"
                 style="border-top:1px solid var(--glass-border);">
              <span style="font-size:0.82rem;color:var(--text-light);">
                <i class="bi bi-question-circle"></i>
                <?= $paket['jumlah_soal'] ?> soal
              </span>

              <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'user'): ?>
                <a href="pages/user/ujian.php?paket_id=<?= $paket['id'] ?>"
                   class="btn btn-accent-glass btn-sm hover-lift">
                  <i class="bi bi-play-fill"></i> Kerjakan
                </a>
              <?php else: ?>
                <a href="login.php" class="btn btn-light-custom btn-sm hover-lift">
                  <i class="bi bi-lock"></i> Login dulu
                </a>
              <?php endif; ?>
            </div>

          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</section>

<!-- ===================== FITUR ===================== -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-700" style="color:var(--text-dark);">Kenapa SoalKu?</h2>
    </div>
    <div class="row g-4 justify-content-center">

      <?php
      $features = [
        ['bi-lightning-charge', 'var(--primary-dark)', 'Skoring Otomatis',
         'Hasil dan skor langsung muncul setelah kamu submit ujian.'],
        ['bi-collection', 'var(--accent-dark)', 'Bank Soal Lengkap',
         'Tersedia soal pilihan ganda dan true/false dari berbagai kategori.'],
        ['bi-shield-check', 'var(--primary-dark)', 'Aman & Terstruktur',
         'Data kamu tersimpan aman dengan sistem autentikasi yang terenkripsi.'],
        ['bi-phone', 'var(--accent-dark)', 'Responsif',
         'Tampil optimal di perangkat apapun, dari mobile hingga desktop.'],
      ];
      foreach ($features as $f): ?>
      <div class="col-12 col-sm-6 col-lg-3 fade-in delay-1">
        <div class="clean-card p-4 text-center h-100 hover-lift">
          <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
               style="width:54px;height:54px;background:var(--primary-light);">
            <i class="bi <?= $f[0] ?>" style="font-size:1.4rem;color:var(--primary);"></i>
          </div>
          <h6 class="fw-700 mb-2"><?= $f[2] ?></h6>
          <p class="text-mid mb-0" style="font-size:0.85rem;line-height:1.6;"><?= $f[3] ?></p>
        </div>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>