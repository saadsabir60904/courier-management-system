<?php
// ─── Shared Footer Component ───────────────────────────────────────────────
?>
<?php if ($role === 'admin' || $role === 'agent'): ?>
  </div> <!-- /.content -->
  </div> <!-- /.main -->
  </div> <!-- /.layout -->
<?php else: ?>
  </div> <!-- /.page-content -->
<?php endif; ?>

<!-- AOS Animation Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js" defer></script>
<!-- Main JS: handles preloader, page-wipe, counters, mega-menu -->
<script src="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/js/main.js" defer></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // ── AOS Init ─────────────────────────────────────────────────────────────
    if (typeof AOS !== 'undefined') {
      AOS.init({ once: true, duration: 800, offset: 40 });
    }

    // ── Sidebar Toggle (admin / agent layout) ─────────────────────────────────
    const hamburgerBtn   = document.getElementById('hamburgerBtn');
    const sidebar        = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (hamburgerBtn && sidebar && sidebarOverlay) {
      function toggleSidebar() {
        sidebar.classList.toggle('active');
        sidebarOverlay.classList.toggle('active');
      }
      hamburgerBtn.addEventListener('click', toggleSidebar);
      sidebarOverlay.addEventListener('click', toggleSidebar);
    }
  });
</script>
</body>

</html>