document.addEventListener("DOMContentLoaded", () => {

  // ══════════════════════════════════════════════════════════════════════════
  // PRELOADER — dismiss immediately; CSS animation is the fallback safety net
  // ══════════════════════════════════════════════════════════════════════════
  const preloader = document.getElementById('preloader');
  if (preloader) {
    // Instantly hide — no delay needed, the page-wipe covers arrival visuals
    preloader.style.opacity = '0';
    preloader.style.visibility = 'hidden';
    setTimeout(() => { if (preloader.parentNode) preloader.remove(); }, 350);
  }

  // ── Flash Message Auto-dismiss ────────────────────────────────────────────
  document.querySelectorAll('.flash').forEach(msg => {
    setTimeout(() => {
      msg.style.opacity = '0';
      msg.style.transform = 'translateY(-10px)';
      setTimeout(() => { if (msg.parentNode) msg.remove(); }, 300);
    }, 4000);
  });

  // ── Number Counter Animation ───────────────────────────────────────────────
  const counters = document.querySelectorAll('.stat-card__value[data-count], .stat-item__value span[data-count]');
  const counterObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      const target = +el.getAttribute('data-count');
      if (!target) return;
      const tick = () => {
        const cur = +el.innerText;
        const inc = Math.max(1, target / 180);
        if (cur < target) { el.innerText = Math.ceil(cur + inc); setTimeout(tick, 14); }
        else el.innerText = target;
      };
      tick();
      counterObserver.unobserve(el);
    });
  }, { threshold: 0.5 });
  counters.forEach(c => counterObserver.observe(c));

  // ── Timeline Progress Animation ───────────────────────────────────────────
  const tlProgress = document.getElementById('timelineProgress');
  if (tlProgress) {
    setTimeout(() => { tlProgress.style.width = tlProgress.dataset.width + '%'; }, 500);
  }

  // ── Sticky Header scroll darkening ────────────────────────────────────────
  const cmsHeader = document.getElementById('cmsHeader');
  if (cmsHeader) {
    window.addEventListener('scroll', () => {
      cmsHeader.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });
  }

  // ── Mega Menu (dashboard pages) ───────────────────────────────────────────
  const menuTrigger = document.getElementById('menuTrigger');
  const megaMenu = document.getElementById('megaMenu');

  function openMenu() {
    if (!megaMenu) return;
    megaMenu.classList.add('is-open');
    megaMenu.setAttribute('aria-hidden', 'false');
    if (menuTrigger) { menuTrigger.classList.add('is-open'); menuTrigger.setAttribute('aria-expanded', 'true'); }
    document.body.style.overflow = 'hidden';
  }
  function closeMenu() {
    if (!megaMenu) return;
    megaMenu.classList.remove('is-open');
    megaMenu.setAttribute('aria-hidden', 'true');
    if (menuTrigger) { menuTrigger.classList.remove('is-open'); menuTrigger.setAttribute('aria-expanded', 'false'); }
    document.body.style.overflow = '';
  }
  if (menuTrigger && megaMenu) {
    menuTrigger.addEventListener('click', () => {
      megaMenu.classList.contains('is-open') ? closeMenu() : openMenu();
    });
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeMenu();
    });
  }

  // ── Particles JS (login pages only) ──────────────────────────────────────
  if (document.getElementById('particles-js') && typeof particlesJS !== 'undefined') {
    particlesJS('particles-js', {
      "particles": {
        "number": { "value": 30, "density": { "enable": true, "value_area": 900 } },
        "color": { "value": "#ffffff" },
        "shape": { "type": "circle" },
        "opacity": { "value": 0.08 },
        "size": { "value": 2, "random": true },
        "line_linked": { "enable": true, "distance": 160, "color": "#ffffff", "opacity": 0.04, "width": 1 },
        "move": { "enable": true, "speed": 0.6 }
      },
      "interactivity": { "detect_on": "canvas", "events": { "onhover": { "enable": false }, "onclick": { "enable": false } } },
      "retina_detect": true
    });
  }

  // ══════════════════════════════════════════════════════════════════════════
  // PAGE-WIPE TRANSITION SYSTEM
  // ══════════════════════════════════════════════════════════════════════════
  const pageWipe = document.getElementById('pageWipe');

  if (pageWipe) {
    // ENTRANCE — new page has loaded, wipe slides OFF to the right to reveal content.
    // We mark pageWipe as "was covering" by checking sessionStorage flag set during exit.
    const cameFromWipe = sessionStorage.getItem('wipeNav') === '1';
    sessionStorage.removeItem('wipeNav');

    if (cameFromWipe) {
      // Start fully covering the screen, then animate off to the right
      pageWipe.style.transition = 'none';
      pageWipe.style.animation = 'none';
      pageWipe.style.transform = 'translateX(0%)';

      // Force reflow so the state above is painted before we add the animation
      void pageWipe.offsetWidth;

      pageWipe.style.transition = '';
      pageWipe.style.animation = '';
      pageWipe.classList.add('wipe-leave'); // slide off to the right

      pageWipe.addEventListener('animationend', () => {
        pageWipe.classList.remove('wipe-leave');
        pageWipe.style.transform = 'translateX(-101%)';
      }, { once: true });
    } else {
      // Direct load / no wipe navigation — just ensure wipe is hidden off-screen
      pageWipe.style.transform = 'translateX(-101%)';
    }

    // Back-button fix: clear ALL wipe state when page restored from bfcache
    window.addEventListener('pageshow', e => {
      if (e.persisted) {
        pageWipe.style.transition = 'none';
        pageWipe.style.animation = 'none';
        pageWipe.classList.remove('is-wiping', 'wipe-enter', 'wipe-leave');
        pageWipe.style.transform = 'translateX(-101%)';
        requestAnimationFrame(() => {
          pageWipe.style.transition = '';
          pageWipe.style.animation = '';
          pageWipe.style.transform = '';
        });
      }
    });
  }

  // EXIT — intercept link clicks and wipe before navigating
  document.addEventListener('click', e => {
    const link = e.target.closest('a');
    if (!link) return;
    const href = link.getAttribute('href');
    if (
      !href ||
      href.startsWith('#') ||
      href.startsWith('mailto:') ||
      href.startsWith('tel:') ||
      href.startsWith('javascript:') ||
      link.target === '_blank' ||
      link.hasAttribute('download') ||
      e.ctrlKey || e.metaKey || e.shiftKey
    ) return;
    // Only intercept same-origin links
    try {
      const url = new URL(href, window.location.origin);
      if (url.origin !== window.location.origin) return;
    } catch (_) { return; }

    e.preventDefault();
    closeMenu(); // close any open mega menu

    if (pageWipe) {
      // Mark that the next page load came from a wipe navigation
      sessionStorage.setItem('wipeNav', '1');

      // Reset all animation state, then trigger the enter-wipe (slide in from left)
      pageWipe.classList.remove('wipe-leave', 'wipe-enter', 'is-wiping');
      pageWipe.style.transform = '';
      pageWipe.style.animation = 'none';
      void pageWipe.offsetWidth; // force reflow to restart animation

      pageWipe.style.animation = '';
      pageWipe.classList.add('wipe-enter'); // slide in from the left

      pageWipe.addEventListener('animationend', () => {
        window.location.href = href;
      }, { once: true });

      // Safety fallback: navigate even if animationend doesn't fire (CDN blocker etc.)
      setTimeout(() => { window.location.href = href; }, 1200);
    } else {
      window.location.href = href;
    }
  });

});

// ── Confirmation Dialog ────────────────────────────────────────────────────────
function confirmDelete() { return confirm('Are you sure you want to delete this record?'); }
