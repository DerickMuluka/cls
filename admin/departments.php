<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$depts = $pdo->query("SELECT d.*, u.full_name AS head_name, (SELECT COUNT(*) FROM courses WHERE department_id=d.id) AS course_count FROM departments d LEFT JOIN users u ON u.id=d.head_id ORDER BY d.name")->fetchAll();
$pageTitle = 'Departments';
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
  <div class="dash-header"><h1>Departments</h1></div>
  <div class="toolbar"><span></span><a class="btn btn-primary" href="<?= e(base_url('admin/department-create.php')) ?>">+ Create</a></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Code</th><th>Name</th><th>Head</th><th>Courses</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($depts as $d): ?>
      <tr><td><?= e($d['code']) ?></td><td><?= e($d['name']) ?></td><td><?= e($d['head_name'] ?? 'None') ?></td>
          <td><?= (int)$d['course_count'] ?></td>
          <td><span class="status-badge <?= $d['is_active']?'status-active':'status-suspended' ?>"><?= $d['is_active']?'Active':'Inactive' ?></span></td>
          <td class="row-actions">
            <a class="btn btn-sm btn-outline" href="<?= e(base_url('admin/department-edit.php')) ?>?id=<?= (int)$d['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="<?= e(base_url('admin/department-delete.php')) ?>?id=<?= (int)$d['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete?');">Delete</a>
          </td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>