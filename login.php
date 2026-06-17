<?php
$page_title = 'Login';
$base = '';
require_once 'includes/config.php';
require_once 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nama, email, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                header('Location: pages/admin/dashboard.php');
            } else {
                header('Location: pages/user/dashboard.php');
            }
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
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
          <h4 class="fw-800" style="color:var(--text-dark); letter-spacing:-0.5px;">Selamat Datang Kembali</h4>
          <p class="text-mid" style="font-size:0.95rem;">Masuk ke akun kamu untuk mulai ujian</p>
        </div>

        <!-- Card -->
        <div class="clean-card p-4 p-md-5 slide-up delay-1">

          <!-- Alert error dari PHP -->
          <?php if ($error): ?>
            <div class="alert-glass alert alert-danger alert-auto-hide d-flex align-items-center gap-2 mb-4">
              <i class="bi bi-exclamation-circle-fill"></i>
              <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>

          <!-- Alert sukses dari register -->
          <?php if (isset($_GET['registered'])): ?>
            <div class="alert-glass alert alert-success alert-auto-hide d-flex align-items-center gap-2 mb-4">
              <i class="bi bi-check-circle-fill"></i>
              Registrasi berhasil! Silakan login.
            </div>
          <?php endif; ?>

          <form id="formLogin" method="POST" action="login.php" novalidate>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label fw-600" style="font-size:0.875rem;">
                Email
              </label>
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
            <div class="mb-4">
              <label class="form-label fw-600" style="font-size:0.875rem;">
                Password
              </label>
              <div class="input-group">
                <span class="input-group-text"
                      style="background:rgba(255,255,255,0.5);border:1px solid var(--glass-border);border-right:0;">
                  <i class="bi bi-lock" style="color:var(--text-light);"></i>
                </span>
                <input type="password" id="password" name="password"
                       class="form-control form-control-glass"
                       style="border-left:0;border-right:0;"
                       placeholder="Masukkan password">
                <button type="button" class="input-group-text"
                        style="background:rgba(255,255,255,0.5);border:1px solid var(--glass-border);border-left:0;cursor:pointer;"
                        data-toggle-password="password">
                  <i class="bi bi-eye" style="color:var(--text-light);"></i>
                </button>
              </div>
              <div class="field-error" id="err-password">
                <i class="bi bi-exclamation-circle"></i> Password wajib diisi.
              </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary-glass w-100 py-2 hover-lift mt-2">
              <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>

          </form>

          <hr style="border-color:rgba(0,0,0,0.05);margin:1.8rem 0;">

          <p class="text-center mb-0" style="font-size:0.95rem;color:var(--text-mid);">
            Belum punya akun?
            <a href="register.php" class="fw-700" style="color:var(--primary);text-decoration:none;">
              Daftar sekarang
            </a>
          </p>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const form     = document.getElementById('formLogin');
  const email    = document.getElementById('email');
  const password = document.getElementById('password');
  const errEmail = document.getElementById('err-email');
  const errPass  = document.getElementById('err-password');

  // Validasi live saat user mengetik
  email.addEventListener('input', function () {
    const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value.trim());
    errEmail.classList.toggle('show', !valid && this.value !== '');
  });

  password.addEventListener('input', function () {
    errPass.classList.toggle('show', this.value === '');
  });

  // Validasi sebelum submit
  form.addEventListener('submit', function (e) {
    let valid = true;

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      errEmail.classList.add('show');
      valid = false;
    }

    if (password.value.trim() === '') {
      errPass.classList.add('show');
      valid = false;
    }

    if (!valid) e.preventDefault();
  });
});
</script>

<?php require_once 'includes/footer.php'; ?>