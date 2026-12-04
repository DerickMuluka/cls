<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();
$uid = (int)current_user()['id'];
$stmt = $pdo->prepare("
    SELECT DISTINCT u.unique_number, u.full_name, u.email, u.phone, c.title AS course_title
    FROM enrollments e
    JOIN users u ON u.id = e.user_id
    JOIN courses c ON c.id = e.course_id
    WHERE e.status = 'approved'
      AND c.id IN (SELECT course_id FROM course_units u2 JOIN unit_lecturers ul ON ul.unit_id=u2.id WHERE ul.lecturer_id=:u)
    ORDER BY u.full_name
");
$stmt->execute([':u'=>$uid]); $rows = $stmt->fetchAll();
$pageTitle = 'My Students';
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
  <div class="dash-header"><h1>My Students</h1></div>
  <?php if (empty($rows)): ?><p class="empty-state">No approved students yet.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Admission No.</th><th>Name</th><th>Email</th><th>Course</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['unique_number']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['course_title']) ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>
</main></div></body></html>