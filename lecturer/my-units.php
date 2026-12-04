<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();
$uid = (int)current_user()['id'];
$units = units_for_lecturer($pdo, $uid);
$pageTitle = 'My Units';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-lecturer.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>My Units</h1></div>
  <?php if (empty($units)): ?>
    <p class="empty-state">No units assigned to you yet. Ask admin to assign you.</p>
  <?php else: ?>
    <div class="card-grid">
      <?php foreach ($units as $u): ?>
        <article class="course-card"><div class="course-body">
          <span class="course-code"><?= e($u['unit_code']) ?></span>
          <h3><?= e($u['unit_title']) ?></h3>
          <p><?= e($u['course_title']) ?></p>
          <div class="course-meta"><span><?= (int)$u['credit_hours'] ?> credits</span></div>
          <div class="course-actions">
            <a class="btn btn-sm btn-primary" href="<?= e(base_url('lecturer/marks.php')) ?>?unit=<?= (int)$u['id'] ?>">Enter Marks</a>
            <a class="btn btn-sm btn-outline" href="<?= e(base_url('lecturer/notes.php')) ?>?unit=<?= (int)$u['id'] ?>">Notes</a>
            <a class="btn btn-sm btn-outline" href="<?= e(base_url('lecturer/assignments.php')) ?>?unit=<?= (int)$u['id'] ?>">Assignments</a>
          </div>
        </div></article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main></div></body></html>