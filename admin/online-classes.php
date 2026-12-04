<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();

$uid = (int)current_user()['id'];
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';

$stmt = $pdo->prepare("
    SELECT o.*, u.unit_code, u.unit_title
    FROM online_classes o
    JOIN course_units u ON u.id = o.unit_id
    JOIN unit_lecturers ul ON ul.unit_id = u.id AND ul.lecturer_id = :lid
    WHERE o.created_by = :by
    ORDER BY o.scheduled_at DESC
");
$stmt->execute([':lid'=>$uid, ':by'=>$uid]);
$rows = $stmt->fetchAll();

$pageTitle = 'Online Classes';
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
  <div class="dash-header"><h1>Online Classes</h1></div>
  <?php if ($status): ?><div class="alert alert-success">Action completed.</div><?php endif; ?>
  <div class="toolbar">
    <span></span>
    <a class="btn btn-primary" href="<?= e(base_url('lecturer/online-class-form.php')) ?>">+ New Online Class</a>
  </div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Unit</th><th>Title</th><th>Platform</th><th>Scheduled</th><th>Link</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['unit_code']) ?><br><small><?= e($r['unit_title']) ?></small></td>
        <td><?= e($r['title']) ?></td>
        <td><?= e($r['platform']) ?></td>
        <td><?= e(format_datetime($r['scheduled_at'])) ?></td>
        <td><a class="btn btn-sm btn-primary" href="<?= e($r['meeting_url']) ?>" target="_blank" rel="noopener">Join</a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (empty($rows)): ?><tr><td colspan="5" class="empty-state">No online classes scheduled.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</main></div></body></html>