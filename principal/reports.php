<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_principal();
$students = $pdo->query("SELECT id, unique_number, full_name, email FROM users WHERE role='student' ORDER BY full_name")->fetchAll();
$pageTitle = 'Reports';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-principal.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>Student Reports</h1></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Admission No.</th><th>Name</th><th>Email</th><th>Action</th></tr></thead>
    <tbody><?php foreach ($students as $s): ?>
      <tr><td><?= e($s['unique_number']) ?></td><td><?= e($s['full_name']) ?></td><td><?= e($s['email']) ?></td>
          <td><a class="btn btn-sm btn-primary" href="<?= e(base_url('principal/report-view.php')) ?>?student=<?= (int)$s['id'] ?>">View</a></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>