<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];

$myCourses = array_map('intval', array_column(
    $pdo->query("SELECT course_id FROM enrollments WHERE user_id=$uid AND status='approved'")->fetchAll(),
    'course_id'
));
$inCourses = $myCourses ? implode(',', $myCourses) : '0';

$rows = $pdo->query("
    SELECT a.*, u.full_name AS author
    FROM announcements a
    LEFT JOIN users u ON u.id=a.posted_by
    WHERE a.is_active = 1
      AND (a.audience = 'all'
           OR a.audience = 'students'
           OR (a.audience = 'course' AND a.course_id IN ($inCourses)))
    ORDER BY a.created_at DESC
")->fetchAll();
$pageTitle = 'Announcements';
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
  <div class="dash-header"><h1>Announcements</h1></div>
  <?php if (empty($rows)): ?><p class="empty-state">No announcements yet.</p>
  <?php else: foreach ($rows as $r): ?>
    <div class="panel">
      <h2><?= e($r['title']) ?></h2>
      <p class="hint"><?= e(format_datetime($r['created_at'])) ?> &middot; <?= e($r['author'] ?? 'System') ?></p>
      <p><?= nl2br(e($r['body'])) ?></p>
    </div>
  <?php endforeach; endif; ?>
</main></div></body></html>