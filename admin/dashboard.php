<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$stats = [
    'students'   => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn(),
    'lecturers'  => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='lecturer'")->fetchColumn(),
    'principals' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='principal'")->fetchColumn(),
    'pending'    => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status='pending'")->fetchColumn(),
    'courses'    => (int)$pdo->query("SELECT COUNT(*) FROM courses WHERE is_active=1")->fetchColumn(),
    'units'      => (int)$pdo->query("SELECT COUNT(*) FROM course_units WHERE is_active=1")->fetchColumn(),
    'enrolls'    => (int)$pdo->query("SELECT COUNT(*) FROM enrollments WHERE status='pending'")->fetchColumn(),
    'unread'     => (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn(),
];
$recentUsers = $pdo->query("SELECT unique_number, full_name, email, role, status, created_at FROM users ORDER BY created_at DESC LIMIT 6")->fetchAll();
$pageTitle = 'Admin Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head>
<body class="dash-body">
<div class="dash-layout">
  <?php require __DIR__ . '/../includes/sidebar-admin.php'; ?>
  <main class="dash-main">
    <div class="dash-header">
      <h1>Admin Dashboard</h1>
      <p>Welcome, <?= e(current_user()['full_name']) ?> (<?= e(current_user()['unique_number']) ?>)</p>
    </div>

    <div class="stat-grid">
      <div class="stat-card"><span>Students</span><strong><?= $stats['students'] ?></strong></div>
      <div class="stat-card"><span>Lecturers</span><strong><?= $stats['lecturers'] ?></strong></div>
      <div class="stat-card"><span>Principals</span><strong><?= $stats['principals'] ?></strong></div>
      <div class="stat-card warn"><span>Pending Users</span><strong><?= $stats['pending'] ?></strong></div>
      <div class="stat-card"><span>Active Courses</span><strong><?= $stats['courses'] ?></strong></div>
      <div class="stat-card"><span>Units</span><strong><?= $stats['units'] ?></strong></div>
      <div class="stat-card warn"><span>Pending Enrollments</span><strong><?= $stats['enrolls'] ?></strong></div>
      <div class="stat-card info"><span>Unread Messages</span><strong><?= $stats['unread'] ?></strong></div>
    </div>

    <div class="panel">
      <div class="panel-head">
        <h2>Recent Users</h2>
        <a class="btn btn-sm btn-outline" href="<?= e(base_url('admin/users.php')) ?>">Manage</a>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr><th>No.</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th></tr>
          </thead>
          <tbody>
            <?php foreach ($recentUsers as $u): ?>
              <tr>
                <td><?= e($u['unique_number']) ?></td>
                <td><?= e($u['full_name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e(ucfirst($u['role'])) ?></td>
                <td><span class="status-badge status-<?= e($u['status']) ?>"><?= e(ucfirst($u['status'])) ?></span></td>
                <td><?= e(format_date($u['created_at'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
</body>
</html>