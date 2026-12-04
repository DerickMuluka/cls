<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();
$uid = (int)current_user()['id'];
$myUnits = units_for_lecturer($pdo, $uid);
$notesCount = $pdo->prepare("SELECT COUNT(*) FROM notes WHERE uploaded_by=:u"); $notesCount->execute([':u'=>$uid]);
$asgCount = $pdo->prepare("SELECT COUNT(*) FROM assignments WHERE created_by=:u"); $asgCount->execute([':u'=>$uid]);
$exmCount = $pdo->prepare("SELECT COUNT(*) FROM exams WHERE created_by=:u"); $exmCount->execute([':u'=>$uid]);
$pageTitle = 'Lecturer Dashboard';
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
  <div class="dash-header"><h1>Welcome, <?= e(current_user()['full_name']) ?></h1><p><?= e(current_user()['unique_number']) ?></p></div>
  <div class="stat-grid">
    <div class="stat-card"><span>Assigned Units</span><strong><?= count($myUnits) ?></strong></div>
    <div class="stat-card"><span>Notes Uploaded</span><strong><?= (int)$notesCount->fetchColumn() ?></strong></div>
    <div class="stat-card"><span>Assignments Created</span><strong><?= (int)$asgCount->fetchColumn() ?></strong></div>
    <div class="stat-card"><span>Exams Created</span><strong><?= (int)$exmCount->fetchColumn() ?></strong></div>
  </div>
  <div class="panel"><h2>Assigned Units</h2>
    <?php if (empty($myUnits)): ?><p>No units assigned yet.</p>
    <?php else: ?>
    <div class="table-wrap"><table class="data-table">
      <thead><tr><th>Unit Code</th><th>Title</th><th>Course</th><th>Credits</th><th>Actions</th></tr></thead>
      <tbody><?php foreach ($myUnits as $u): ?>
        <tr><td><?= e($u['unit_code']) ?></td><td><?= e($u['unit_title']) ?></td><td><?= e($u['course_title']) ?></td><td><?= (int)$u['credit_hours'] ?></td>
            <td><a class="btn btn-sm btn-primary" href="<?= e(base_url('lecturer/marks.php')) ?>?unit=<?= (int)$u['id'] ?>">Enter Marks</a></td></tr>
      <?php endforeach; ?></tbody>
    </table></div>
    <?php endif; ?>
  </div>
</main></div></body></html>