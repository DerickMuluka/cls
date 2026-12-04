<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];
$stmt = $pdo->prepare("SELECT c.* FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE e.user_id=:u AND e.status='approved'");
$stmt->execute([':u'=>$uid]); $courses = $stmt->fetchAll();
$pageTitle = 'My Courses';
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
  <div class="dash-header"><h1>My Courses</h1></div>
  <?php if (empty($courses)): ?><p>No approved courses yet.</p>
  <?php else: ?>
  <div class="card-grid"><?php foreach ($courses as $c): ?>
    <article class="course-card">
      <div class="course-image"><img src="<?= e($c['image_url']) ?>" alt=""></div>
      <div class="course-body"><span class="course-code"><?= e($c['course_code']) ?></span>
        <h3><?= e($c['title']) ?></h3><p><?= e(mb_strimwidth($c['description'],0,120,'...')) ?></p>
      </div>
    </article>
  <?php endforeach; ?></div>
  <?php endif; ?>
</main></div></body></html>