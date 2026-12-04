<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];
$stmt = $pdo->prepare("
  SELECT u.*, c.title AS course_title, lec.full_name AS lecturer_name, ue.created_at AS enrolled_at
  FROM unit_enrollments ue
  JOIN course_units u ON u.id = ue.unit_id
  JOIN courses c ON c.id = u.course_id
  LEFT JOIN users lec ON lec.id = u.lecturer_id
  WHERE ue.user_id = :u AND ue.status = 'approved'
  ORDER BY c.title, u.unit_code
");
$stmt->execute([':u'=>$uid]); $rows = $stmt->fetchAll();
$pageTitle = 'My Units';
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
  <div class="dash-header"><h1>My Units</h1><p>You are enrolled in these units by your lecturers.</p></div>
  <?php if (empty($rows)): ?>
    <p class="empty-state">No units yet. Units are assigned by your lecturer after course approval.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Code</th><th>Title</th><th>Course</th><th>Lecturer</th><th>Credits</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['unit_code']) ?></td><td><?= e($r['unit_title']) ?></td><td><?= e($r['course_title']) ?></td><td><?= e($r['lecturer_name'] ?? 'Unassigned') ?></td><td><?= (int)$r['credit_hours'] ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>
</main></div></body></html>