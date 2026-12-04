<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_lecturer();

$uid = (int)current_user()['id'];
$units = units_for_lecturer($pdo, $uid);
$unitId = isset($_GET['unit']) ? (int)$_GET['unit'] : ($units[0]['id'] ?? 0);
$status = isset($_GET['status']) ? (string)$_GET['status'] : '';

$unit = null;
$rows = [];
if ($unitId > 0 && lecturer_can_edit_unit($pdo, $uid, $unitId)) {
    $stmt = $pdo->prepare("SELECT u.*, c.title AS course_title, c.course_code FROM course_units u JOIN courses c ON c.id=u.course_id WHERE u.id=:id");
    $stmt->execute([':id'=>$unitId]);
    $unit = $stmt->fetch();

    if ($unit) {
        $stmt = $pdo->prepare("
            SELECT u.id, u.unique_number, u.full_name, u.email,
                   r.id AS result_id, r.cat1, r.cat2, r.main_exam, r.grade, r.remarks, r.submitted
            FROM users u
            JOIN enrollments e ON e.user_id = u.id AND e.course_id = :course AND e.status = 'approved'
            LEFT JOIN unit_results r ON r.user_id = u.id AND r.unit_id = :unit
            WHERE u.role = 'student' AND u.status = 'active'
            ORDER BY u.full_name
        ");
        $stmt->execute([':course'=>$unit['course_id'], ':unit'=>$unitId]);
        $rows = $stmt->fetchAll();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $unitIdPost = post_int('unit_id');
    if ($unitIdPost > 0 && lecturer_can_edit_unit($pdo, $uid, $unitIdPost)) {
        $studentIds = $_POST['student_id'] ?? [];
        $cat1s      = $_POST['cat1'] ?? [];
        $cat2s      = $_POST['cat2'] ?? [];
        $mains      = $_POST['main_exam'] ?? [];

        foreach ($studentIds as $i => $sid) {
            $sid = (int)$sid;
            $c1 = ($cat1s[$i] ?? '') === '' ? null : max(0, min(30, (int)$cat1s[$i]));
            $c2 = ($cat2s[$i] ?? '') === '' ? null : max(0, min(30, (int)$cat2s[$i]));
            $mn = ($mains[$i] ?? '') === '' ? null : max(0, min(70, (int)$mains[$i]));

            $eval = evaluate_unit($c1, $c2, $mn);

            $find = $pdo->prepare("SELECT * FROM unit_results WHERE user_id=:u AND unit_id=:ui");
            $find->execute([':u'=>$sid, ':ui'=>$unitIdPost]);
            $existing = $find->fetch();

            if ($existing) {
                $pdo->prepare("UPDATE unit_results SET cat1=:c1, cat2=:c2, main_exam=:mn, grade=:g, remarks=:r, recorded_by=:by WHERE id=:id")
                    ->execute([':c1'=>$c1, ':c2'=>$c2, ':mn'=>$mn, ':g'=>$eval['grade'], ':r'=>$eval['remarks'], ':by'=>$uid, ':id'=>$existing['id']]);
                audit_marks($pdo, (int)$existing['id'], $sid, $unitIdPost,
                    $existing['cat1'] !== null ? (int)$existing['cat1'] : null, $c1,
                    $existing['cat2'] !== null ? (int)$existing['cat2'] : null, $c2,
                    $existing['main_exam'] !== null ? (int)$existing['main_exam'] : null, $mn,
                    $uid, 'Lecturer update');
            } else {
                $pdo->prepare("INSERT INTO unit_results (user_id, unit_id, cat1, cat2, main_exam, grade, remarks, recorded_by) VALUES (:u,:ui,:c1,:c2,:mn,:g,:r,:by)")
                    ->execute([':u'=>$sid, ':ui'=>$unitIdPost, ':c1'=>$c1, ':c2'=>$c2, ':mn'=>$mn, ':g'=>$eval['grade'], ':r'=>$eval['remarks'], ':by'=>$uid]);
                $newId = (int)$pdo->lastInsertId();
                audit_marks($pdo, $newId, $sid, $unitIdPost, null, $c1, null, $c2, null, $mn, $uid, 'Lecturer create');
            }
        }
        log_activity($uid, 'marks_save', "Unit $unitIdPost marks saved");
        redirect_status(base_url('lecturer/marks.php') . '?unit=' . $unitIdPost, 'saved');
    }
}

$pageTitle = 'Marks Entry';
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
  <div class="dash-header">
    <h1>Marks Entry</h1>
    <p>CAT1 out of 30, CAT2 out of 30, MAIN out of 70. Final = (CAT1 + CAT2) / 2 + MAIN, out of 100.</p>
  </div>

  <?php if ($status==='saved'): ?><div class="alert alert-success">Marks saved.</div><?php endif; ?>

  <?php if (empty($units)): ?>
    <p class="empty-state">No units assigned. Ask admin.</p>
  <?php else: ?>
    <div class="panel">
      <h2>Select Unit</h2>
      <form method="get" class="filter-bar">
        <select name="unit" onchange="this.form.submit()" style="padding:.5rem;min-width:340px;">
          <?php foreach ($units as $u): ?>
            <option value="<?= (int)$u['id'] ?>" <?= $unitId===(int)$u['id']?'selected':'' ?>>
              <?= e($u['course_title']) ?> &middot; <?= e($u['unit_code']) ?> - <?= e($u['unit_title']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>

    <?php if ($unit): ?>
      <?php if (empty($rows)): ?>
        <p class="empty-state">No students enrolled in the parent course yet.</p>
      <?php else: ?>
        <form method="post" class="panel">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="unit_id" value="<?= $unitId ?>">
          <div class="table-wrap"><table class="data-table">
            <thead><tr>
              <th>Admission No.</th><th>Student</th>
              <th>CAT1 (/30)</th><th>CAT2 (/30)</th><th>MAIN (/70)</th>
              <th>Final (/100)</th><th>Grade</th><th>Remarks</th>
            </tr></thead>
            <tbody>
            <?php foreach ($rows as $r):
              $eval = evaluate_unit(
                  $r['cat1'] !== null ? (int)$r['cat1'] : null,
                  $r['cat2'] !== null ? (int)$r['cat2'] : null,
                  $r['main_exam'] !== null ? (int)$r['main_exam'] : null
              );
            ?>
              <tr>
                <td><?= e($r['unique_number']) ?></td>
                <td><?= e($r['full_name']) ?></td>
                <td>
                  <input type="hidden" name="student_id[]" value="<?= (int)$r['id'] ?>">
                  <input type="number" name="cat1[]" value="<?= $r['cat1'] !== null ? (int)$r['cat1'] : '' ?>" min="0" max="30" style="width:70px;padding:.3rem;">
                </td>
                <td><input type="number" name="cat2[]" value="<?= $r['cat2'] !== null ? (int)$r['cat2'] : '' ?>" min="0" max="30" style="width:70px;padding:.3rem;"></td>
                <td><input type="number" name="main_exam[]" value="<?= $r['main_exam'] !== null ? (int)$r['main_exam'] : '' ?>" min="0" max="70" style="width:80px;padding:.3rem;"></td>
                <td><strong><?= $eval['total'] ?? '-' ?></strong></td>
                <td><?= e($eval['grade']) ?></td>
                <td><?= e($eval['remarks']) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table></div>
          <div class="form-actions" style="margin-top:1rem;">
            <button class="btn btn-primary" type="submit">Save All Marks</button>
          </div>
        </form>
      <?php endif; ?>
    <?php endif; ?>
  <?php endif; ?>
</main></div></body></html>