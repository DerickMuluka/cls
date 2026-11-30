<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin_or_principal();

$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$rows = $pdo->query("SELECT a.*, u.full_name AS author, c.title AS course_title FROM announcements a LEFT JOIN users u ON u.id=a.posted_by LEFT JOIN courses c ON c.id=a.course_id ORDER BY a.created_at DESC")->fetchAll();
$pageTitle = 'Announcements';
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
  <div class="dash-header"><h1>Announcements</h1></div>
  <?php if ($status==='created'||$status==='deleted'): ?><div class="alert alert-success">Action completed.</div><?php endif; ?>
  <div class="toolbar"><span></span><a class="btn btn-primary" href="<?= e(base_url('admin/announcement-form.php')) ?>">+ New Announcement</a></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Title</th><th>Audience</th><th>Author</th><th>Posted</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['title']) ?><br><small><?= e(mb_strimwidth($r['body'],0,120,'...')) ?></small></td>
          <td><?= e(ucfirst($r['audience'])) ?><?php if ($r['course_title']): ?><br><small><?= e($r['course_title']) ?></small><?php endif; ?></td>
          <td><?= e($r['author'] ?? 'System') ?></td>
          <td><?= e(format_datetime($r['created_at'])) ?></td>
          <td class="row-actions">
            <a class="btn btn-sm btn-outline" href="<?= e(base_url('admin/announcement-form.php')) ?>?id=<?= (int)$r['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="<?= e(base_url('admin/announcement-delete.php')) ?>?id=<?= (int)$r['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete?');">Delete</a>
          </td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>