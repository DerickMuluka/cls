<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Coast Digital Learning Centre';
$user = current_user();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
  <script src="<?= e(base_url('assets/js/main.js')) ?>" defer></script>
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a href="<?= e(base_url('index.php')) ?>" class="brand">
      <span class="brand-mark">CDLC</span>
      <span class="brand-text"><strong>Coast Digital</strong><small>Learning Centre</small></span>
    </a>
    <button class="nav-toggle" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
    <nav class="main-nav" aria-label="Main navigation">
      <a href="<?= e(base_url('index.php')) ?>" class="<?= $current === 'index.php' ? 'active' : '' ?>">Home</a>
      <a href="<?= e(base_url('about.php')) ?>" class="<?= $current === 'about.php' ? 'active' : '' ?>">About</a>
      <a href="<?= e(base_url('courses.php')) ?>" class="<?= $current === 'courses.php' ? 'active' : '' ?>">Courses</a>
      <a href="<?= e(base_url('resources.php')) ?>" class="<?= $current === 'resources.php' ? 'active' : '' ?>">Resources</a>
      <a href="<?= e(base_url('gallery.php')) ?>" class="<?= $current === 'gallery.php' ? 'active' : '' ?>">Gallery</a>
      <a href="<?= e(base_url('contact.php')) ?>" class="<?= $current === 'contact.php' ? 'active' : '' ?>">Contact</a>
      <?php if ($user): ?>
        <a href="<?= e(role_home($user['role'])) ?>" class="btn-nav">Dashboard</a>
        <a href="<?= e(base_url('logout.php')) ?>" class="btn-nav btn-outline">Logout</a>
      <?php else: ?>
        <a href="<?= e(base_url('login.php')) ?>" class="btn-nav">Login</a>
        <a href="<?= e(base_url('register.php')) ?>" class="btn-nav btn-primary">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main>