<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_trainer();
$uid = current_user()['id'];

$myCourses = $pdo->prepare("SELECT c.*, (SELECT COUNT(*) FROM registrations WHERE course_id=c.id AND status='approved') AS student_count FROM courses c WHERE c.trainer_id=:t ORDER BY c.title");
$myCourses->execute([':t' => $uid]);
$courses = $myCourses->fetchAll();

$totalStudents = array_sum(array_column($courses, 'student_count'));

$upcoming = $pdo->prepare("SELECT s.*, c.title FROM course_schedule s JOIN courses c ON c.id=s.course_id WHERE c.trainer_id=:t AND s.is_active=1 ORDER BY FIELD(s.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), s.start_time");
$upcoming->execute([':t' => $uid]);
$schedules = $upcoming->fetchAll();

$pageTitle = 'Trainer Dashboard'; $base = base_url(); $current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e($base) ?>assets/css/style.css">
<link rel="stylesheet" href="<?= e($base) ?>assets/css/dashboard.css"></head>
<body class="dash-body"><div class="dash-layout">
<aside class="dash-sidebar">
  <div class="dash-brand">CDLC Trainer</div>
  <nav class="dash-nav">
    <a href="<?= e($base) ?>trainer/dashboard.php" class="<?= $current==='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="<?= e($base) ?>trainer/my-courses.php" class="<?= $current==='my-courses.php'?'active':'' ?>">My Courses</a>
    <a href="<?= e($base) ?>trainer/my-students.php" class="<?= $current==='my-students.php'?'active':'' ?>">My Students</a>
    <a href="<?= e($base) ?>index.php">View Site</a>
    <a href="<?= e($base) ?>logout.php">Logout</a>
  </nav>
</aside>
<main class="dash-main">
  <div class="dash-header"><h1>Welcome, <?= e(current_user()['full_name']) ?></h1><p>Trainer dashboard overview.</p></div>
  <div class="stat-grid">
    <div class="stat-card"><span>My Courses</span><strong><?= count($courses) ?></strong></div>
    <div class="stat-card"><span>Total Students</span><strong><?= (int)$totalStudents ?></strong></div>
    <div class="stat-card"><span>Active Schedules</span><strong><?= count($schedules) ?></strong></div>
  </div>
  <div class="panel"><h2>My Assigned Courses</h2>
    <?php if (empty($courses)): ?><p>No courses assigned to you yet.</p>
    <?php else: ?>
      <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Course</th><th>Code</th><th>Level</th><th>Students</th></tr></thead>
        <tbody><?php foreach ($courses as $c): ?>
          <tr><td><?= e($c['title']) ?></td><td><?= e($c['course_code']) ?></td><td><?= e($c['skill_level']) ?></td><td><?= (int)$c['student_count'] ?></td></tr>
        <?php endforeach; ?></tbody>
      </table></div>
    <?php endif; ?>
  </div>
  <div class="panel"><h2>My Schedule</h2>
    <?php if (empty($schedules)): ?><p>No schedules yet.</p>
    <?php else: ?><ul class="mini-list"><?php foreach ($schedules as $s): ?>
      <li><strong><?= e($s['title']) ?></strong> - <?= e($s['day_of_week']) ?>, <?= e(format_time($s['start_time'])) ?> - <?= e(format_time($s['end_time'])) ?> at <?= e($s['venue']) ?></li>
    <?php endforeach; ?></ul><?php endif; ?>
  </div>
</main></div></body></html>