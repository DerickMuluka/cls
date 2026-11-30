<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Resources | Coast Digital Learning Centre';

$isMember = is_logged_in();
$sql = "SELECT n.*, u.unit_code, u.unit_title, c.title AS course_title
        FROM notes n
        JOIN course_units u ON u.id = n.unit_id
        JOIN courses c ON c.id = u.course_id
        WHERE 1=1";
if (!$isMember) $sql .= " AND n.is_public = 1";
$sql .= " ORDER BY n.created_at DESC";
$resources = $pdo->query($sql)->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><h1>Learning Resources</h1><p>Notes and tutorials from our units.</p></div></section>
<section class="section">
  <div class="container">
    <?php if (!$isMember): ?>
      <div class="alert alert-info">Some materials are members-only. <a href="<?= e(base_url('login.php')) ?>">Sign in</a> or <a href="<?= e(base_url('register.php')) ?>">register</a>.</div>
    <?php endif; ?>
    <?php if (empty($resources)): ?>
      <p class="empty-state">No resources available yet.</p>
    <?php else: ?>
      <div class="resource-grid">
        <?php foreach ($resources as $r): ?>
          <article class="resource-card reveal">
            <span class="resource-type"><?= e($r['unit_code']) ?></span>
            <h3><?= e($r['title']) ?></h3>
            <p><?= e($r['description']) ?></p>
            <small><?= e($r['course_title']) ?> &middot; <?= e($r['unit_title']) ?></small>
            <?php if ($r['file_path']): ?><a class="btn btn-sm btn-primary" href="<?= e(base_url($r['file_path'])) ?>" target="_blank" rel="noopener">Download</a><?php endif; ?>
            <?php if ($r['external_url']): ?><a class="btn btn-sm btn-outline" href="<?= e($r['external_url']) ?>" target="_blank" rel="noopener">Open Link</a><?php endif; ?>
            <?php if ($r['tutorial_url']): ?><a class="btn btn-sm btn-outline" href="<?= e($r['tutorial_url']) ?>" target="_blank" rel="noopener">Tutorial</a><?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>