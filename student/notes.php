<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];
$stmt = $pdo->prepare("SELECT n.*, u.unit_code, u.unit_title, c.title AS course_title FROM notes n JOIN course_units u ON u.id=n.unit_id JOIN courses c ON c.id=u.course_id JOIN enrollments e ON e.course_id=c.id WHERE e.user_id=:u AND e.status='approved' ORDER BY n.created_at DESC");
$stmt->execute([':u'=>$uid]); $rows = $stmt->fetchAll();
$pageTitle = 'Notes';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-student.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>Notes</h1></div>
  <?php if (empty($rows)): ?><p>No notes yet.</p>
  <?php else: ?>
  <div class="resource-grid"><?php foreach ($rows as $n): ?>
    <article class="resource-card">
      <span class="resource-type"><?= e($n['unit_code']) ?></span>
      <h3><?= e($n['title']) ?></h3>
      <p><?= e($n['description']) ?></p>
      <small><?= e($n['course_title']) ?></small>
      <?php if ($n['file_path']): ?><a class="btn btn-sm btn-primary" href="<?= e(base_url($n['file_path'])) ?>" target="_blank" rel="noopener">Download</a><?php endif; ?>
      <?php if ($n['external_url']): ?><a class="btn btn-sm btn-outline" href="<?= e($n['external_url']) ?>" target="_blank" rel="noopener">Open</a><?php endif; ?>
      <?php if ($n['tutorial_url']): ?><a class="btn btn-sm btn-outline" href="<?= e($n['tutorial_url']) ?>" target="_blank" rel="noopener">Tutorial</a><?php endif; ?>
    </article>
  <?php endforeach; ?></div>
  <?php endif; ?>
</main></div></body></html>