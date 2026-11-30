<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$msgs = $pdo->query("SELECT * FROM contact_messages ORDER BY is_read ASC, created_at DESC")->fetchAll();
$pageTitle = 'Messages';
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
  <div class="dash-header"><h1>Messages</h1></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>From</th><th>Subject</th><th>Status</th><th>Received</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($msgs as $m): ?>
      <tr><td><?= e($m['full_name']) ?><br><small><?= e($m['email']) ?></small></td>
          <td><?= e($m['subject']) ?></td>
          <td><span class="status-badge <?= $m['is_read']?'status-active':'status-pending' ?>"><?= $m['is_read']?'Read':'Unread' ?></span></td>
          <td><?= e(format_datetime($m['created_at'])) ?></td>
          <td><a class="btn btn-sm btn-outline" href="<?= e(base_url('admin/message-view.php')) ?>?id=<?= (int)$m['id'] ?>">View</a></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>