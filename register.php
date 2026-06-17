<?php
$page_title = 'Daftar Akun';
$base = '';
require_once 'includes/config.php';
require_once 'includes/header.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim(mysqli_real_escape_string($conn, $_POST['nama']     ?? ''));
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email']    ?? ''));
    $password = $_POST['password']  ?? '';
    $confirm  = $_POST['confirm']   ?? '';

    // Validasi server-side
    if (empty($nama) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        // Cek email sudah terdaftar
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = 'Email sudah terdaftar. Gunakan email lain.';
        } else {
            mysqli_stmt_close($stmt);

            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt2  = mysqli_prepare($conn,
                "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'user')"
            );
            mysqli_stmt_bind_param($stmt2, 'sss', $nama, $email, $hashed);

            if (mysqli_stmt_execute($stmt2)) {
                mysqli_stmt_close($stmt2);
                header('Location: login.php?registered=1');
                exit;
            } else {
                $error = 'Terjadi kesalahan. Silakan coba lagi.';
            }
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<div class="page-wrapper d-flex align-items-center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-7 col-lg-5">

        <!-- Header -->
        <div class="text-center mb-4 fade-in">
          <a href="index.php" class="navbar-brand d-inline-block mb-3" style="font-size:1.8rem;">
            Soal<span style="color:var(--accent);">Ku</span>
          </a>
          <h4 class="fw-800" style="color:var(--text-dark); letter-spacing:-0.5px;">Buat Akun Baru</h4>
          <p class="text-mid" style="font-size:0.95rem;">Daftar gratis dan mulai berlatih sekarang</p>
        </div>

        <!-- Card -->
        <div class="clean-card p-4 p-md-5 slide-up delay-1">

          <?php if ($error): ?>
            <div class="alert-glass alert alert-danger alert-auto-hide d-flex align-items-center gap-2 mb-4">
              <i class="bi bi-exclamation-circle-fill"></i>
              <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>

          <form id="formRegister" method="POST" action="register.php" novalidate>

            <!-- Nama -->
            <div class="mb-3">
              <label class="form-label fw-600" style="font-size:0.875rem;">Nama Lengkap</label>
              <div class="input-group">
                <span class="input-group-text"
                      style="background:rgba(255,255,255,0.5);border:1px solid var(--glass-border);border-right:0;">
                  <i class="bi bi-person" style="color:var(--text-light);"></i>
                </span>
                <input type="text" id="nama" name="nama"
                       class="form-control form-control-glass"
                       style="border-left:0;"
                       placeholder="Nama lengkap kamu"
                       value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
              </div>
              <div class="field-error" id="err-nama">
                <i class="bi bi-exclamation-circle"></i> Nama wajib diisi.
              </div>
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label fw-600" style="font-size:0.875rem;">Email</label>
              <div class="input-group">
                <span class="input-group-text"
                      style="background:rgba(255,255,255,0.5);border:1px solid var(--glass-border);border-right:0;">
                  <i class="bi bi-envelope" style="color:var(--text-light);"></i>
                </span>
                <input type="email" id="email" name="email"
                       class="form-control form-control-glass"
                       style="border-left:0;"
                       placeholder="nama@email.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
              </div>
              <div class="field-error" id="err-email">
                <i class="bi bi-exclamation-circle"></i> Format email tidak valid.
              </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label class="form-label fw-600" style="font-size:0.875rem;">Password</label>
              <div class="input-group">
                <span class="input-group-text"
                      style="background:rgba(255,255,255,0.5);border:1px solid var(--glass-border);border-right:0;">
                  <i class="bi bi-lock" style="color:var(--text-light);"></i>
                </span>
                <input type="password" id="password" name="password"
                       class="form-control form-control-glass"
                       style="border-left:0;border-right:0;"
                       placeholder="Minimal 6 karakter">
                <button type="button" class="input-group-text"
                        style="background:rgba(255,255,255,0.5);border:1px solid var(--glass-border);border-left:0;cursor:pointer;"
                        data-toggle-password="password">
                  <i class="bi bi-eye" style="color:var(--text-light);"></i>
                </button>
              </div>
              <!-- Password strength bar -->
              <div class="mt-2" id="strength-wrap" style="display:none;">
                <div class="progress" style="height:5px;border-radius:10px;">
                  <div id="strength-bar" class="progress-bar" style="width:0%;border-radius:10px;transition:all 0.3s;"></div>
                </div>
                <div id="strength-text" style="font-size:0.75rem;margin-top:4px;color:var(--text-light);"></div>
              </div>
              <div class="field-error" id="err-password">
                <i class="bi bi-exclamation-circle"></i> Password minimal 6 karakter.
              </div>
            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-4">
              <label class="form-label fw-600" style="font-size:0.875rem;">Konfirmasi Password</label>
              <div class="input-group">
                <span class="input-group-text"
                      style="background:rgba(255,255,255,0.5);border:1px solid var(--glass-border);border-right:0;">
                  <i class="bi bi-lock-fill" style="color:var(--text-light);"></i>
                </span>
                <input type="password" id="confirm" name="confirm"
                       class="form-control form-control-glass"
                       style="border-left:0;border-right:0;"
                       placeholder="Ulangi password">
                <button type="button" class="input-group-text"
                        style="background:rgba(255,255,255,0.5);border:1px solid var(--glass-border);border-left:0;cursor:pointer;"
                        data-toggle-password="confirm">
                  <i class="bi bi-eye" style="color:var(--text-light);"></i>
                </button>
              </div>
              <div class="field-error" id="err-confirm">
                <i class="bi bi-exclamation-circle"></i> Password tidak cocok.
              </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-accent-glass w-100 py-2 hover-lift mt-2">
              <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
            </button>

          </form>

          <hr style="border-color:rgba(0,0,0,0.05);margin:1.8rem 0;">

          <p class="text-center mb-0" style="font-size:0.95rem;color:var(--text-mid);">
            Sudah punya akun?
            <a href="login.php" class="fw-700" style="color:var(--primary);text-decoration:none;">
              Login di sini
            </a>
          </p>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const form     = document.getElementById('formRegister');
  const nama     = document.getElementById('nama');
  const email    = document.getElementById('email');
  const password = document.getElementById('password');
  const confirm  = document.getElementById('confirm');

  const errNama    = document.getElementById('err-nama');
  const errEmail   = document.getElementById('err-email');
  const errPass    = document.getElementById('err-password');
  const errConfirm = document.getElementById('err-confirm');

  // ---- Password strength ----
  const strengthWrap = document.getElementById('strength-wrap');
  const strengthBar  = document.getElementById('strength-bar');
  const strengthText = document.getElementById('strength-text');

  function checkStrength(val) {
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    return score;
  }

  password.addEventListener('input', function () {
    const val = this.value;
    errPass.classList.toggle('show', val.length > 0 && val.length < 6);

    if (val.length === 0) {
      strengthWrap.style.display = 'none';
      return;
    }

    strengthWrap.style.display = 'block';
    const score = checkStrength(val);
    const levels = [
      { pct: '20%', color: '#e07a7a', label: 'Sangat Lemah' },
      { pct: '40%', color: '#e8c96d', label: 'Lemah' },
      { pct: '60%', color: '#e8c96d', label: 'Cukup' },
      { pct: '80%', color: 'var(--accent)', label: 'Kuat' },
      { pct: '100%', color: 'var(--accent-dark)', label: 'Sangat Kuat' },
    ];
    const lvl = levels[Math.min(score - 1, 4)] || levels[0];
    strengthBar.style.width       = lvl.pct;
    strengthBar.style.background  = lvl.color;
    strengthText.textContent      = lvl.label;
    strengthText.style.color      = lvl.color;
  });

  // ---- Live validasi ----
  nama.addEventListener('input', function () {
    errNama.classList.toggle('show', this.value.trim() === '');
  });

  email.addEventListener('input', function () {
    const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value.trim());
    errEmail.classList.toggle('show', !valid && this.value !== '');
  });

  confirm.addEventListener('input', function () {
    errConfirm.classList.toggle('show', this.value !== password.value);
  });

  // ---- Validasi submit ----
  form.addEventListener('submit', function (e) {
    let valid = true;

    if (nama.value.trim() === '') {
      errNama.classList.add('show'); valid = false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      errEmail.classList.add('show'); valid = false;
    }
    if (password.value.length < 6) {
      errPass.classList.add('show'); valid = false;
    }
    if (confirm.value !== password.value) {
      errConfirm.classList.add('show'); valid = false;
    }

    if (!valid) e.preventDefault();
  });
});
</script>

<?php require_once 'includes/footer.php'; ?>