<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect(role_home($_SESSION['user']['role']));
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$pageTitle = 'Login | Coast Digital Learning Centre';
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
    <h1>One Login. Every Role.</h1>
    <p>Students, lecturers, principals, and administrators sign in here. You will be routed to your dashboard automatically.</p>
    <ul class="auth-features">
      <li>Students - courses, notes, exams</li>
      <li>Lecturers - units, assignments, exams</li>
      <li>Principal - reports and oversight</li>
      <li>Admin - full system control</li>
    </ul>
  </div></div>
  <div class="auth-form-panel"><div class="auth-form-inner">
    <a href="<?= e(base_url('index.php')) ?>" class="auth-back">&larr; Home</a>
    <h2>Sign in</h2>
    <p class="auth-subtitle">Enter your credentials</p>
    <?php if ($status==='invalid'): ?><div class="alert alert-error">Invalid email or password.</div>
    <?php elseif ($status==='required'): ?><div class="alert alert-error">Complete all fields.</div>
    <?php elseif ($status==='pending'): ?><div class="alert alert-info">Your account is awaiting administrator approval.</div>
    <?php elseif ($status==='suspended'): ?><div class="alert alert-error">Account suspended.</div>
    <?php elseif ($status==='rejected'): ?><div class="alert alert-error">Registration rejected.</div>
    <?php elseif ($status==='logged_out'): ?><div class="alert alert-success">Logged out.</div>
    <?php elseif ($status==='registered'): ?><div class="alert alert-success">Account created. Await admin approval.</div>
    <?php elseif ($status==='forbidden'): ?><div class="alert alert-error">No permission for that page.</div><?php endif; ?>
    <form action="<?= e(base_url('process/login-process.php')) ?>" method="post" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="form-group"><label>Email</label><input type="email" name="email" autocomplete="email" required maxlength="190"></div>
      <div class="form-group"><label>Password</label>
        <div class="password-wrap">
          <input type="password" id="login-password" name="password" autocomplete="current-password" required>
          <button type="button" class="toggle-password" aria-label="Show password" data-target="login-password">
            <svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M12 5c-5 0-9 4.5-10 7 1 2.5 5 7 10 7s9-4.5 10-7c-1-2.5-5-7-10-7zm0 11a4 4 0 110-8 4 4 0 010 8zm0-2a2 2 0 100-4 2 2 0 000 4z"/></svg>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Sign In</button>
    </form>
    <p class="auth-switch">New? <a href="<?= e(base_url('register.php')) ?>">Create an account</a></p>
  </div></div>
</div>
</body></html>