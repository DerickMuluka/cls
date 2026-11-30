<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Gallery | Coast Digital Learning Centre';
$imgs = $pdo->query("SELECT * FROM gallery WHERE is_active=1 ORDER BY display_order, id")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><h1>Gallery</h1><p>Life at Coast Digital.</p></div></section>
<section class="section"><div class="container">
  <?php if (empty($imgs)): ?><p class="empty-state">No images yet.</p>
  <?php else: ?>
  <div class="gallery-grid"><?php foreach ($imgs as $g): ?>
    <figure class="gallery-item reveal">
      <img src="<?= e($g['image_url']) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
      <figcaption><strong><?= e($g['title']) ?></strong><span><?= e($g['description']) ?></span></figcaption>
    </figure>
  <?php endforeach; ?></div>
  <?php endif; ?>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>