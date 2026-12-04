<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_principal();
$rows = $pdo->query("SELECT u.*, c.title AS course_title, c.course_code, lec.full_name AS lecturer FROM course_units u JOIN courses c ON c.id=u.course_id LEFT JOIN users lec ON lec.id=u.lecturer_id ORDER BY c.title, u.unit_code")->fetchAll();
$pageTitle = 'Units';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-principal.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>Units</h1></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Code</th><th>Title</th><th>Course</th><th>Lecturer</th><th>Credits</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['unit_code']) ?></td><td><?= e($r['unit_title']) ?></td><td><?= e($r['course_title']) ?></td><td><?= e($r['lecturer'] ?? 'Unassigned') ?></td><td><?= (int)$r['credit_hours'] ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>