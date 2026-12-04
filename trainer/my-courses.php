<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_trainer();
$uid = current_user()['id'];
$stmt = $pdo->prepare("SELECT c.*, d.name AS dept FROM courses c LEFT JOIN departments d ON d.id=c.department_id WHERE c.trainer_id=:t ORDER BY c.title");
$stmt->execute([':t'=>$uid]); $courses = $stmt->fetchAll();
$pageTitle = 'My Courses'; $base = base_url(); $current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e($base) ?>assets/css/style.css">
<link rel="stylesheet" href="<?= e($base) ?>assets/css/dashboard.css"></head>
<body class="dash-body"><div class="dash-layout">
<aside class="dash-sidebar"><div class="dash-brand">CDLC Trainer</div>
<nav class="dash-nav">
<a href="<?= e($base) ?>trainer/dashboard.php" class="<?= $current==='dashboard.php'?'active':'' ?>">Dashboard</a>
<a href="<?= e($base) ?>trainer/my-courses.php" class="<?= $current==='my-courses.php'?'active':'' ?>">My Courses</a>
<a href="<?= e($base) ?>trainer/my-students.php" class="<?= $current==='my-students.php'?'active':'' ?>">My Students</a>
<a href="<?= e($base) ?>logout.php">Logout</a>
</nav></aside>
<main class="dash-main"><div class="dash-header"><h1>My Courses</h1></div>
<?php if (empty($courses)): ?><p>No courses assigned.</p><?php else: ?>
<div class="card-grid"><?php foreach ($courses as $c): ?>
<article class="course-card"><div class="course-body">
  <span class="course-code"><?= e($c['course_code']) ?></span>
  <h3><?= e($c['title']) ?></h3>
  <p><?= e(mb_strimwidth($c['description'], 0, 120, '...')) ?></p>
  <div class="course-meta"><span><?= (int)$c['duration_weeks'] ?> weeks</span><span><?= e($c['dept'] ?? 'No dept') ?></span></div>
</div></article>
<?php endforeach; ?></div>
<?php endif; ?>
</main></div></body></html>