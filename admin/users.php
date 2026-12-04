<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin_or_principal();
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$role = isset($_GET['role']) && in_array($_GET['role'], ['student','lecturer','principal','admin'], true) ? $_GET['role'] : '';
$filter = isset($_GET['filter']) && in_array($_GET['filter'], ['pending','active','suspended','rejected'], true) ? $_GET['filter'] : '';
$sql = "SELECT * FROM users WHERE 1=1"; $params = [];
if ($role)   { $sql .= " AND role=:r";   $params[':r'] = $role; }
if ($filter) { $sql .= " AND status=:s"; $params[':s'] = $filter; }
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $users = $stmt->fetchAll();
$pageTitle = 'Users';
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
  <div class="dash-header"><h1>Users</h1><p>All system users with unique numbers.</p></div>
  <?php if ($status==='created'||$status==='updated'||$status==='deleted'||$status==='approved'||$status==='suspended'): ?>
    <div class="alert alert-success">Action completed.</div>
  <?php endif; ?>
  <div class="toolbar">
    <div class="filter-bar">
      <a href="?" class="filter-chip <?= $role===''&&$filter===''?'active':'' ?>">All</a>
      <a href="?role=student" class="filter-chip <?= $role==='student'?'active':'' ?>">Students</a>
      <a href="?role=lecturer" class="filter-chip <?= $role==='lecturer'?'active':'' ?>">Lecturers</a>
      <a href="?role=principal" class="filter-chip <?= $role==='principal'?'active':'' ?>">Principals</a>
      <a href="?filter=pending" class="filter-chip <?= $filter==='pending'?'active':'' ?>">Pending</a>
    </div>
    <a href="<?= e(base_url('admin/user-create.php')) ?>" class="btn btn-primary">+ Create User</a>
  </div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>No.</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($users as $u): ?>
      <tr>
        <td><?= e($u['unique_number']) ?></td>
        <td><?= e($u['full_name']) ?></td>
        <td><?= e($u['email']) ?></td>
        <td><?= e(ucfirst($u['role'])) ?></td>
        <td><span class="status-badge status-<?= e($u['status']) ?>"><?= e(ucfirst($u['status'])) ?></span></td>
        <td class="row-actions">
          <a href="<?= e(base_url('admin/user-edit.php')) ?>?id=<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
          <?php if ($u['id'] !== current_user()['id'] && ($_SESSION['user']['role'] ?? '') === 'admin'): ?>
            <a href="<?= e(base_url('admin/user-delete.php')) ?>?id=<?= (int)$u['id'] ?>&csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?');">Delete</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>