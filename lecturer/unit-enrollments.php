<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();

$uid = (int)current_user()['id'];
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$myUnits = units_for_lecturer($pdo, $uid);
$selectedUnit = isset($_GET['unit']) ? (int)$_GET['unit'] : ($myUnits[0]['id'] ?? 0);

$eligible = [];
$enrolled = [];
$unitInfo = null;
if ($selectedUnit > 0 && lecturer_can_edit_unit($pdo, $uid, $selectedUnit)) {
    $stmt = $pdo->prepare("SELECT u.*, c.title AS course_title FROM course_units u JOIN courses c ON c.id=u.course_id WHERE u.id=:id");
    $stmt->execute([':id'=>$selectedUnit]); $unitInfo = $stmt->fetch();

    if ($unitInfo) {
        $elig = $pdo->prepare("
            SELECT u.id, u.unique_number, u.full_name, u.email
            FROM enrollments e JOIN users u ON u.id=e.user_id
            WHERE e.course_id = :c AND e.status = 'approved'
              AND u.id NOT IN (SELECT user_id FROM unit_enrollments WHERE unit_id = :unit)
            ORDER BY u.full_name
        ");
        $elig->execute([':c'=>$unitInfo['course_id'], ':unit'=>$selectedUnit]);
        $eligible = $elig->fetchAll();

        $enr = $pdo->prepare("
            SELECT ue.*, u.unique_number, u.full_name, u.email
            FROM unit_enrollments ue JOIN users u ON u.id=ue.user_id
            WHERE ue.unit_id = :unit ORDER BY u.full_name
        ");
        $enr->execute([':unit'=>$selectedUnit]);
        $enrolled = $enr->fetchAll();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $unitId = post_int('unit_id');
    $ids = $_POST['student_ids'] ?? [];
    if ($unitId > 0 && is_array($ids) && count($ids) > 0 && lecturer_can_edit_unit($pdo, $uid, $unitId)) {
        $ins = $pdo->prepare("INSERT IGNORE INTO unit_enrollments (user_id, unit_id, enrolled_by, status) VALUES (:u,:ui,:by,'approved')");
        foreach ($ids as $sid) $ins->execute([':u'=>(int)$sid, ':ui'=>$unitId, ':by'=>$uid]);
        log_activity($uid, 'unit_enroll', "Enrolled " . count($ids) . " into unit $unitId");
        redirect_status(base_url('lecturer/unit-enrollments.php') . '?unit=' . $unitId, 'enrolled');
    }
    redirect(base_url('lecturer/unit-enrollments.php'));
}

$pageTitle = 'Enroll Students to Units';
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
  <div class="dash-header"><h1>Enroll Students to Units</h1></div>
  <?php if ($status==='enrolled'): ?><div class="alert alert-success">Enrollment saved.</div><?php endif; ?>
  <?php if (empty($myUnits)): ?>
    <p class="empty-state">No units assigned to you.</p>
  <?php else: ?>
    <div class="panel">
      <form method="get" class="filter-bar">
        <select name="unit" onchange="this.form.submit()" style="padding:.5rem;">
          <?php foreach ($myUnits as $u): ?>
            <option value="<?= (int)$u['id'] ?>" <?= $selectedUnit===(int)$u['id']?'selected':'' ?>><?= e($u['course_title']) ?> &middot; <?= e($u['unit_code']) ?> - <?= e($u['unit_title']) ?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>
    <?php if (!empty($eligible)): ?>
      <form method="post" class="panel">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="unit_id" value="<?= $selectedUnit ?>">
        <h2>Eligible Students</h2>
        <div class="table-wrap"><table class="data-table">
          <thead><tr><th>Select</th><th>Admission No.</th><th>Name</th><th>Email</th></tr></thead>
          <tbody><?php foreach ($eligible as $s): ?>
            <tr><td><input type="checkbox" name="student_ids[]" value="<?= (int)$s['id'] ?>"></td>
                <td><?= e($s['unique_number']) ?></td><td><?= e($s['full_name']) ?></td><td><?= e($s['email']) ?></td></tr>
          <?php endforeach; ?></tbody>
        </table></div>
        <div class="form-actions"><button class="btn btn-primary">Enroll Selected</button></div>
      </form>
    <?php endif; ?>
    <?php if (!empty($enrolled)): ?>
      <div class="panel">
        <h2>Currently Enrolled</h2>
        <div class="table-wrap"><table class="data-table">
          <thead><tr><th>Admission No.</th><th>Name</th><th>Email</th><th>Date</th></tr></thead>
          <tbody><?php foreach ($enrolled as $s): ?>
            <tr><td><?= e($s['unique_number']) ?></td><td><?= e($s['full_name']) ?></td><td><?= e($s['email']) ?></td><td><?= e(format_date($s['created_at'])) ?></td></tr>
          <?php endforeach; ?></tbody>
        </table></div>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</main></div></body></html>