<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();
$uid = (int)current_user()['id'];
$unitFilter = isset($_GET['unit']) ? (int)$_GET['unit'] : 0;
$myUnits = units_for_lecturer($pdo, $uid);
$myUnits = array_map(fn($u) => ['id'=>$u['id'], 'unit_code'=>$u['unit_code'], 'unit_title'=>$u['unit_title']], $myUnits);
$ids = array_column($myUnits, 'id');
if (empty($ids)) { $notes = []; }
else {
    $in = implode(',', array_map('intval', $ids));
    $sql = "SELECT n.*, u.unit_code, u.unit_title FROM notes n JOIN course_units u ON u.id=n.unit_id WHERE n.unit_id IN ($in)";
    if ($unitFilter) $sql .= " AND n.unit_id = " . $unitFilter;
    $sql .= " ORDER BY n.created_at DESC";
    $notes = $pdo->query($sql)->fetchAll();
}
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$pageTitle = 'Notes';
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
  <div class="dash-header"><h1>Notes</h1></div>
  <?php if ($status): ?><div class="alert alert-success">Action completed.</div><?php endif; ?>
  <div class="toolbar"><span></span><a class="btn btn-primary" href="<?= e(base_url('lecturer/note-form.php')) ?>">+ Add Note</a></div>
  <div class="table-wrap"><table class="data-table">
    <thead><tr><th>Unit</th><th>Title</th><th>Public</th><th>Created</th></tr></thead>
    <tbody><?php foreach ($notes as $n): ?>
      <tr><td><?= e($n['unit_code']) ?></td><td><?= e($n['title']) ?></td><td><?= $n['is_public']?'Yes':'No' ?></td><td><?= e(format_date($n['created_at'])) ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
</main></div></body></html>