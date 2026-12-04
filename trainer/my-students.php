<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_trainer();
$uid = current_user()['id'];
$stmt = $pdo->prepare("SELECT u.full_name, u.email, u.phone, c.title AS course, r.status, r.created_at FROM registrations r JOIN users u ON u.id=r.user_id JOIN courses c ON c.id=r.course_id WHERE c.trainer_id=:t AND r.status='approved' ORDER BY u.full_name");
$stmt->execute([':t'=>$uid]); $students = $stmt->fetchAll();
$pageTitle = 'My Students'; $base = base_url(); $current = basename($_SERVER['PHP_SELF']);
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
<main class="dash-main"><div class="dash-header"><h1>My Students</h1></div>
<?php if (empty($students)): ?><p>No approved students in your courses yet.</p><?php else: ?>
<div class="table-wrap"><table class="data-table">
<thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Enrolled</th></tr></thead>
<tbody><?php foreach ($students as $s): ?>
<tr><td><?= e($s['full_name']) ?></td><td><?= e($s['email']) ?></td><td><?= e($s['phone']) ?></td><td><?= e($s['course']) ?></td><td><?= e(format_date($s['created_at'])) ?></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php endif; ?>
</main></div></body></html>