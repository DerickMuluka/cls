<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$notes = $pdo->query("SELECT n.*, u.unit_code, u.unit_title, c.title AS course_title FROM notes n JOIN course_units u ON u.id=n.unit_id JOIN courses c ON c.id=u.course_id ORDER BY n.created_at DESC")->fetchAll();
$pageTitle = 'Notes';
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
  <div class="dash-header"><h1>Notes / Learning Materials</h1></div>
  <?php if ($status==='created'||$status==='updated'||$status==='deleted'): ?><div class="alert alert-success">Action completed.</div><?php endif; ?>
  <div class="toolbar"><span></span><a class="btn btn-primary" href="<?= e(base_url('admin/note-form.php')) ?>">+ Add Note</a></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Unit</th><th>Title</th><th>Type</th><th>Created</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($notes as $n): ?>
      <tr><td><?= e($n['unit_code']) ?><br><small><?= e($n['unit_title']) ?></small></td>
          <td><?= e($n['title']) ?></td>
          <td><?= $n['file_path'] ? 'File' : ($n['external_url'] ? 'Link' : 'Tutorial') ?></td>
          <td><?= e(format_date($n['created_at'])) ?></td>
          <td class="row-actions">
            <a class="btn btn-sm btn-outline" href="<?= e(base_url('admin/note-form.php')) ?>?id=<?= (int)$n['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="<?= e(base_url('admin/note-delete.php')) ?>?id=<?= (int)$n['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete?');">Delete</a>
          </td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>