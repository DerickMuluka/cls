<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_student();
$uid = (int)current_user()['id'];
$stmt = $pdo->prepare("SELECT o.*, u.unit_code FROM online_classes o JOIN course_units u ON u.id=o.unit_id JOIN courses c ON c.id=u.course_id JOIN enrollments e ON e.course_id=c.id WHERE e.user_id=:u AND e.status='approved' ORDER BY o.scheduled_at DESC");
$stmt->execute([':u'=>$uid]); $rows = $stmt->fetchAll();
$pageTitle = 'Online Classes';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(base_url('assets/css/dashboard.css')) ?>">
</head><body class="dash-body"><div class="dash-layout">
<?php require __DIR__ . '/../includes/sidebar-student.php'; ?>
<main class="dash-main">
  <div class="dash-header"><h1>Online Classes</h1></div>
  <?php if (empty($rows)): ?><p>No online classes scheduled.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Unit</th><th>Title</th><th>Platform</th><th>Scheduled</th><th>Join</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['unit_code']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['platform']) ?></td>
          <td><?= e(format_datetime($r['scheduled_at'])) ?></td>
          <td><a class="btn btn-sm btn-primary" href="<?= e($r['meeting_url']) ?>" target="_blank" rel="noopener">Join</a>
              <?php if ($r['meeting_id']): ?><br><small>ID: <?= e($r['meeting_id']) ?></small><?php endif; ?>
              <?php if ($r['passcode']): ?><br><small>Pass: <?= e($r['passcode']) ?></small><?php endif; ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>
</main></div></body></html>