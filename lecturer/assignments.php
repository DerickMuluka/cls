<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();
$uid = (int)current_user()['id'];
$stmt = $pdo->prepare("SELECT a.*, u.unit_code, (SELECT COUNT(*) FROM assignment_submissions WHERE assignment_id=a.id) AS sub_count FROM assignments a JOIN course_units u ON u.id=a.unit_id WHERE a.created_by=:u ORDER BY a.due_date DESC");
$stmt->execute([':u'=>$uid]); $rows = $stmt->fetchAll();
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$pageTitle = 'Assignments';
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
  <div class="dash-header"><h1>Assignments</h1></div>
  <?php if ($status): ?><div class="alert alert-success">Action completed.</div><?php endif; ?>
  <div class="toolbar"><span></span><a class="btn btn-primary" href="<?= e(base_url('lecturer/assignment-form.php')) ?>">+ New Assignment</a></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Unit</th><th>Title</th><th>Due</th><th>Submissions</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['unit_code']) ?></td><td><?= e($r['title']) ?></td><td><?= e(format_datetime($r['due_date'])) ?></td>
          <td><?= (int)$r['sub_count'] ?></td>
          <td><a class="btn btn-sm btn-primary" href="<?= e(base_url('lecturer/assignment-submissions.php')) ?>?id=<?= (int)$r['id'] ?>">View Submissions</a></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>