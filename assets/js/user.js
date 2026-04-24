// ─── user.js — User Portal JS ────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
  // ── Registration form — client-side validation ─────────────────────────────
  const regForm = document.getElementById('registerForm');
  if (regForm) {
    regForm.addEventListener('submit', e => {
      let valid = true;
      clearErrors(regForm);

      const name     = regForm.querySelector('#name');
      const email    = regForm.querySelector('#email');
      const phone    = regForm.querySelector('#phone');
      const password = regForm.querySelector('#password');
      const confirm  = regForm.querySelector('#confirm_password');

      if (!name.value.trim() || name.value.trim().length < 2) {
        showError(name, 'Name must be at least 2 characters.');
        valid = false;
      }
      if (!email.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
        showError(email, 'Enter a valid email address.');
        valid = false;
      }
      if (!phone.value.match(/^[\d\-\+\s]{7,20}$/)) {
        showError(phone, 'Enter a valid phone number.');
        valid = false;
      }
      if (password.value.length < 6) {
        showError(password, 'Password must be at least 6 characters.');
        valid = false;
      }
      if (password.value !== confirm.value) {
        showError(confirm, 'Passwords do not match.');
        valid = false;
      }

      if (!valid) e.preventDefault();
    });
  }

  // ── Track form — ensure non-empty ─────────────────────────────────────────
  const trackForm = document.getElementById('trackForm');
  if (trackForm) {
    trackForm.addEventListener('submit', e => {
      const input = trackForm.querySelector('#consignment_no');
      if (!input.value.trim()) {
        e.preventDefault();
        showError(input, 'Please enter a consignment number.');
      }
    });
  }

  // ── Animate timeline progress bar ─────────────────────────────────────────
  const progressBar = document.getElementById('timelineProgress');
  if (progressBar) {
    const target = progressBar.dataset.width || '0';
    setTimeout(() => { progressBar.style.width = target + '%'; }, 300);
  }

  // ── Auto-print on print page ───────────────────────────────────────────────
  if (document.body.dataset.autoPrint) {
    setTimeout(() => window.print(), 700);
  }
});

function showError(input, msg) {
  input.classList.add('is-invalid');
  const err = document.createElement('div');
  err.className = 'form-error';
  err.textContent = msg;
  input.parentNode.appendChild(err);
}

function clearErrors(form) {
  form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
  form.querySelectorAll('.form-error').forEach(el => el.remove());
}
