<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin_or_principal();

$unitId = isset($_GET['unit']) ? (int)$_GET['unit'] : 0;
$units = $pdo->query("SELECT u.id, u.unit_code, u.unit_title, c.title AS course_title FROM course_units u JOIN courses c ON c.id=u.course_id ORDER BY c.title, u.unit_code")->fetchAll();

$rows = [];
$unit = null;
if ($unitId > 0) {
    $stmt = $pdo->prepare("SELECT u.*, c.title AS course_title FROM course_units u JOIN courses c ON c.id=u.course_id WHERE u.id=:id");
    $stmt->execute([':id'=>$unitId]); $unit = $stmt->fetch();
    if ($unit) {
        $stmt = $pdo->prepare("
            SELECT u.id, u.unique_number, u.full_name,
                   r.id AS result_id, r.cat1, r.cat2, r.main_exam, r.grade, r.remarks, r.submitted
            FROM enrollments e
            JOIN users u ON u.id=e.user_id
            LEFT JOIN unit_results r ON r.user_id=u.id AND r.unit_id=:unit
            WHERE e.course_id=:c AND e.status='approved'
            ORDER BY u.full_name
        ");
        $stmt->execute([':unit'=>$unitId, ':c'=>$unit['course_id']]);
        $rows = $stmt->fetchAll();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $studentIds = $_POST['student_id'] ?? [];
    $cat1s = $_POST['cat1'] ?? []; $cat2s = $_POST['cat2'] ?? []; $mains = $_POST['main_exam'] ?? [];
    $unitPost = post_int('unit_id');
    if ($unitPost > 0) {
        foreach ($studentIds as $i => $sid) {
            $sid = (int)$sid;
            $c1 = ($cat1s[$i] ?? '') === '' ? null : max(0, min(30, (int)$cat1s[$i]));
            $c2 = ($cat2s[$i] ?? '') === '' ? null : max(0, min(30, (int)$cat2s[$i]));
            $mn = ($mains[$i] ?? '') === '' ? null : max(0, min(70, (int)$mains[$i]));
            $eval = evaluate_unit($c1, $c2, $mn);

            $find = $pdo->prepare("SELECT * FROM unit_results WHERE user_id=:u AND unit_id=:ui");
            $find->execute([':u'=>$sid, ':ui'=>$unitPost]);
            $existing = $find->fetch();
            if ($existing) {
                $pdo->prepare("UPDATE unit_results SET cat1=:c1, cat2=:c2, main_exam=:mn, grade=:g, remarks=:r, recorded_by=:by WHERE id=:id")
                    ->execute([':c1'=>$c1, ':c2'=>$c2, ':mn'=>$mn, ':g'=>$eval['grade'], ':r'=>$eval['remarks'], ':by'=>current_user()['id'], ':id'=>$existing['id']]);
                audit_marks($pdo, (int)$existing['id'], $sid, $unitPost,
                    $existing['cat1'] !== null ? (int)$existing['cat1'] : null, $c1,
                    $existing['cat2'] !== null ? (int)$existing['cat2'] : null, $c2,
                    $existing['main_exam'] !== null ? (int)$existing['main_exam'] : null, $mn,
                    current_user()['id'], 'Admin override');
            } else {
                $pdo->prepare("INSERT INTO unit_results (user_id, unit_id, cat1, cat2, main_exam, grade, remarks, recorded_by) VALUES (:u,:ui,:c1,:c2,:mn,:g,:r,:by)")
                    ->execute([':u'=>$sid, ':ui'=>$unitPost, ':c1'=>$c1, ':c2'=>$c2, ':mn'=>$mn, ':g'=>$eval['grade'], ':r'=>$eval['remarks'], ':by'=>current_user()['id']]);
            }
        }
        log_activity(current_user()['id'], 'marks_admin_override', "Unit $unitPost");
        redirect_status(base_url('admin/results.php') . '?unit=' . $unitPost, 'saved');
    }
}
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';
$pageTitle = 'Results';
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
    <h1>Unit Results</h1>
    <p>CAT1 /30, CAT2 /30, MAIN /70. Final = (CAT1 + CAT2) / 2 + MAIN. Changes are audit-logged.</p>
  </div>
  <?php if ($status==='saved'): ?><div class="alert alert-success">Results saved.</div><?php endif; ?>
  <div class="panel">
    <form method="get" class="filter-bar">
      <select name="unit" onchange="this.form.submit()" style="padding:.5rem;min-width:340px;">
        <option value="">-- Select a unit --</option>
        <?php foreach ($units as $u): ?>
          <option value="<?= (int)$u['id'] ?>" <?= $unitId===(int)$u['id']?'selected':'' ?>><?= e($u['course_title']) ?> &middot; <?= e($u['unit_code']) ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
  <?php if ($unit && !empty($rows)): ?>
    <form method="post" class="panel">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="unit_id" value="<?= $unitId ?>">
      <h2><?= e($unit['unit_code']) ?> - <?= e($unit['unit_title']) ?></h2>
      <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Admission No.</th><th>Name</th><th>CAT1 (/30)</th><th>CAT2 (/30)</th><th>MAIN (/70)</th><th>Final (/100)</th><th>Grade</th></tr></thead>
        <tbody><?php foreach ($rows as $r):
          $eval = evaluate_unit(
              $r['cat1'] !== null ? (int)$r['cat1'] : null,
              $r['cat2'] !== null ? (int)$r['cat2'] : null,
              $r['main_exam'] !== null ? (int)$r['main_exam'] : null
          );
        ?>
          <tr>
            <td><?= e($r['unique_number']) ?><input type="hidden" name="student_id[]" value="<?= (int)$r['id'] ?>"></td>
            <td><?= e($r['full_name']) ?></td>
            <td><input type="number" name="cat1[]" value="<?= $r['cat1'] ?? '' ?>" min="0" max="30" style="width:70px;"></td>
            <td><input type="number" name="cat2[]" value="<?= $r['cat2'] ?? '' ?>" min="0" max="30" style="width:70px;"></td>
            <td><input type="number" name="main_exam[]" value="<?= $r['main_exam'] ?? '' ?>" min="0" max="70" style="width:80px;"></td>
            <td><strong><?= $eval['total'] ?? '-' ?></strong></td>
            <td><?= e($eval['grade']) ?></td>
          </tr>
        <?php endforeach; ?></tbody>
      </table></div>
      <div class="form-actions"><button class="btn btn-primary">Save Results</button></div>
    </form>
  <?php elseif ($unit): ?>
    <p class="empty-state">No approved students in this course.</p>
  <?php endif; ?>
</main></div></body></html>