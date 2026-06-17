<?php if (!$is_ujian): ?>
    </div> <!-- End Content Wrapper -->
    
    <footer class="p-4 text-center text-mid" style="border-top:1px solid rgba(0,0,0,0.05); font-size:0.875rem;">
      &copy; <?= date('Y') ?> <strong>SoalKu</strong> — Selamat Berlatih!
    </footer>
  </main>
</div>
<?php else: ?>
    </div> <!-- End Mode Ujian -->
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.getElementById('openSidebar');
    const closeBtn = document.getElementById('closeSidebar');

    if(openBtn && sidebar) openBtn.addEventListener('click', () => sidebar.classList.add('show'));
    if(closeBtn && sidebar) closeBtn.addEventListener('click', () => sidebar.classList.remove('show'));
  });
</script>
</body>
</html>
