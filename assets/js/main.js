'use strict';

// =============================================
// SOALKU — Global JavaScript
// =============================================

// 1. Konfirmasi hapus data (dipanggil dari tombol delete)
function confirmDelete(message) {
  return confirm(message || 'Yakin ingin menghapus data ini? Tindakan tidak dapat dibatalkan.');
}

// 2. Auto-hide alert setelah 4 detik
document.addEventListener('DOMContentLoaded', function () {
  const alerts = document.querySelectorAll('.alert-auto-hide');
  alerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity 0.5s';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 4000);
  });
});

// 3. Highlight nav-link aktif berdasarkan URL
document.addEventListener('DOMContentLoaded', function () {
  const links = document.querySelectorAll('.navbar-nav .nav-link');
  links.forEach(function (link) {
    if (link.href === window.location.href) {
      link.classList.add('active');
    }
  });
});

// 4. Toggle visibilitas password
document.addEventListener('DOMContentLoaded', function () {
  const toggleBtns = document.querySelectorAll('[data-toggle-password]');
  toggleBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const targetId = this.getAttribute('data-toggle-password');
      const input    = document.getElementById(targetId);
      const icon     = this.querySelector('i');
      if (!input) return;

      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
      }
    });
  });
});