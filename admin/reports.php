<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$students = $pdo->query("SELECT u.id, u.unique_number, u.full_name, u.email, (SELECT COUNT(*) FROM enrollments WHERE user_id=u.id AND status='approved') AS courses FROM users u WHERE u.role='student' ORDER BY u.full_name")->fetchAll();
$pageTitle = 'Student Reports';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-admin.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>Student Reports</h1><p>Select a student to view and print the report.</p></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Admission No.</th><th>Name</th><th>Email</th><th>Courses</th><th>Action</th></tr></thead>
    <tbody><?php foreach ($students as $s): ?>
      <tr><td><?= e($s['unique_number']) ?></td><td><?= e($s['full_name']) ?></td><td><?= e($s['email']) ?></td>
          <td><?= (int)$s['courses'] ?></td>
          <td><a class="btn btn-sm btn-primary" href="<?= e(base_url('admin/report-view.php')) ?>?student=<?= (int)$s['id'] ?>">View Report</a></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>