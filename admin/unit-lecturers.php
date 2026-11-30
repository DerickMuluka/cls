<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$unitId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT u.*, c.title AS course_title FROM course_units u JOIN courses c ON c.id=u.course_id WHERE u.id=:id");
$stmt->execute([':id'=>$unitId]);
$unit = $stmt->fetch();
if (!$unit) redirect(base_url('admin/units.php'));

// All active lecturers
$lecturers = $pdo->query("SELECT id, unique_number, full_name FROM users WHERE role='lecturer' AND status='active' ORDER BY full_name")->fetchAll();

// Currently assigned
$assignedStmt = $pdo->prepare("SELECT lecturer_id FROM unit_lecturers WHERE unit_id=:id");
$assignedStmt->execute([':id'=>$unitId]);
$assigned = array_map('intval', array_column($assignedStmt->fetchAll(), 'lecturer_id'));

$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$pageTitle = 'Assign Lecturers';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $ids = $_POST['lecturer_ids'] ?? [];
    if (!is_array($ids)) $ids = [];
    $ids = array_map('intval', $ids);

    // Remove assignments not in the new list
    $pdo->prepare("DELETE FROM unit_lecturers WHERE unit_id=:id")->execute([':id'=>$unitId]);

    // Insert new list
    $ins = $pdo->prepare("INSERT IGNORE INTO unit_lecturers (unit_id, lecturer_id, assigned_by) VALUES (:u,:l,:by)");
    foreach ($ids as $lid) {
        if ($lid > 0) $ins->execute([':u'=>$unitId, ':l'=>$lid, ':by'=>current_user()['id']]);
    }
    log_activity(current_user()['id'], 'unit_lecturer_assign', "Unit $unitId -> " . implode(',', $ids));
    redirect_status(base_url('admin/unit-lecturers.php') . '?id=' . $unitId, 'updated');
}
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
  <div class="dash-header">
    <h1>Assign Lecturers</h1>
    <p><?= e($unit['unit_code']) ?> - <?= e($unit['unit_title']) ?> &middot; <?= e($unit['course_title']) ?></p>
  </div>
  <?php if ($status==='updated'): ?><div class="alert alert-success">Assignments saved.</div><?php endif; ?>
  <form method="post" class="panel form-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <h2>Select Lecturers for this Unit</h2>
    <p class="hint">A unit can have multiple lecturers. All checked lecturers will be able to enter marks and add content for this unit.</p>
    <div class="table-wrap"><table class="data-table">
      <thead><tr><th>Select</th><th>Staff No.</th><th>Name</th></tr></thead>
      <tbody><?php foreach ($lecturers as $l): ?>
        <tr>
          <td><input type="checkbox" name="lecturer_ids[]" value="<?= (int)$l['id'] ?>" <?= in_array((int)$l['id'], $assigned, true) ? 'checked' : '' ?>></td>
          <td><?= e($l['unique_number']) ?></td>
          <td><?= e($l['full_name']) ?></td>
        </tr>
      <?php endforeach; ?></tbody>
    </table></div>
    <div class="form-actions">
      <button class="btn btn-primary">Save Assignments</button>
      <a class="btn btn-outline" href="<?= e(base_url('admin/units.php')) ?>">Back</a>
    </div>
  </form>
</main></div></body></html>