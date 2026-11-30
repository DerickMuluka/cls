<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$logs = $pdo->query("SELECT a.*, u.full_name FROM activity_log a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.created_at DESC LIMIT 200")->fetchAll();
$pageTitle = 'Activity Log';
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
  <div class="dash-header"><h1>Activity Log</h1><p>Last 200 events.</p></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>When</th><th>User</th><th>Action</th><th>Details</th><th>IP</th></tr></thead>
    <tbody><?php foreach ($logs as $l): ?>
      <tr><td><?= e(format_datetime($l['created_at'])) ?></td>
          <td><?= e($l['full_name'] ?? 'System') ?></td>
          <td><?= e($l['action']) ?></td>
          <td><?= e($l['details']) ?></td>
          <td><?= e($l['ip_address']) ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>