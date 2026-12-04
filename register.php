<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect(role_home($_SESSION['user']['role']));
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$pageTitle = 'Register | Coast Digital Learning Centre';
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/auth.css')) ?>">
<script src="<?= e(base_url('assets/js/auth.js')) ?>" defer></script>
</head><body class="auth-body">
<div class="auth-wrapper">
  <div class="auth-visual"><div class="auth-visual-content">
    <span class="brand-mark big">CDLC</span>
    <h1>Create Your Student Account</h1>
    <p>Register to apply for courses. An administrator will assign your admission number and approve your account.</p>
  </div></div>
  <div class="auth-form-panel"><div class="auth-form-inner">
    <a href="<?= e(base_url('index.php')) ?>" class="auth-back">&larr; Home</a>
    <h2>Register as a student</h2>
    <p class="auth-subtitle">All fields are required</p>
    <?php if ($status==='invalid'): ?><div class="alert alert-error">Passwords must match and be 8+ characters.</div>
    <?php elseif ($status==='exists'): ?><div class="alert alert-error">Email already exists. <a href="<?= e(base_url('login.php')) ?>">Sign in</a>.</div>
    <?php elseif ($status==='error'): ?><div class="alert alert-error">Could not create account.</div><?php endif; ?>
    <form action="<?= e(base_url('process/student-register.php')) ?>" method="post" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="form-group"><label>Full name</label><input type="text" name="full_name" required maxlength="120"></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" required maxlength="190"></div>
      <div class="form-group"><label>Phone</label><input type="tel" name="phone" required maxlength="40"></div>
      <div class="form-group"><label>Password</label>
        <div class="password-wrap"><input type="password" id="reg-pass" name="password" minlength="8" required>
          <button type="button" class="toggle-password" aria-label="Show" data-target="reg-pass"><svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 5c-5 0-9 4.5-10 7 1 2.5 5 7 10 7s9-4.5 10-7c-1-2.5-5-7-10-7zm0 11a4 4 0 110-8 4 4 0 010 8zm0-2a2 2 0 100-4 2 2 0 000 4z"/></svg></button>
        </div>
      </div>
      <div class="form-group"><label>Confirm password</label>
        <div class="password-wrap"><input type="password" id="reg-conf" name="confirm_password" minlength="8" required>
          <button type="button" class="toggle-password" aria-label="Show" data-target="reg-conf"><svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 5c-5 0-9 4.5-10 7 1 2.5 5 7 10 7s9-4.5 10-7c-1-2.5-5-7-10-7zm0 11a4 4 0 110-8 4 4 0 010 8zm0-2a2 2 0 100-4 2 2 0 000 4z"/></svg></button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Create Account</button>
    </form>
    <p class="auth-switch">Already have an account? <a href="<?= e(base_url('login.php')) ?>">Sign in</a></p>
  </div></div>
</div>
</body></html>