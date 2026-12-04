<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_principal();
$rows = $pdo->query("SELECT c.*, d.name AS dept, u.full_name AS lecturer, (SELECT COUNT(*) FROM course_units WHERE course_id=c.id) AS unit_count FROM courses c JOIN departments d ON d.id=c.department_id LEFT JOIN users u ON u.id=c.lecturer_id ORDER BY d.name, c.title")->fetchAll();
$pageTitle = 'Courses';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-principal.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>Courses</h1></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Code</th><th>Title</th><th>Dept</th><th>Lecturer</th><th>Units</th></tr></thead>
    <tbody><?php foreach ($rows as $c): ?>
      <tr><td><?= e($c['course_code']) ?></td><td><?= e($c['title']) ?></td><td><?= e($c['dept']) ?></td><td><?= e($c['lecturer'] ?? 'Unassigned') ?></td><td><?= (int)$c['unit_count'] ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>