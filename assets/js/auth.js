document.addEventListener('DOMContentLoaded', function () {
  // Password visibility toggle
  document.querySelectorAll('.toggle-password').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const targetId = this.getAttribute('data-target');
      const input = document.getElementById(targetId);
      if (!input) return;
      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
    });
  });

  // Client-side password match validation
  const regForm = document.querySelector('form[action="process/account-register.php"]');
  if (regForm) {
    const pass = document.getElementById('reg-password');
    const confirm = document.getElementById('reg-confirm');
    regForm.addEventListener('submit', function (e) {
      if (pass && confirm && pass.value !== confirm.value) {
        e.preventDefault();
        alert('Passwords do not match. Please re-enter them.');
        confirm.focus();
      }
    });
  }
});